<?php
function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function site_url(string $path = ''): string {
    global $config;
    return rtrim($config['site']['url'], '/') . ($path ? '/' . ltrim($path, '/') : '');
}
function setting(string $key): string {
    global $config;
    return (string)($config['site'][$key] ?? '');
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function verify_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419); exit('Your session expired. Please go back and try again.');
    }
}
function is_admin(): bool { return !empty($_SESSION['admin_id']); }
function require_admin(): void { if (!is_admin()) { header('Location: login.php'); exit; } }
function slugify(string $text): string {
    $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
    $text = strtolower((string)$text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim((string)$text, '-') ?: 'story';
}
function excerpt(string $text, int $length = 155): string {
    $plain = trim(preg_replace('/\s+/', ' ', strip_tags($text)));
    return mb_strlen($plain) > $length ? mb_substr($plain, 0, $length - 1) . '…' : $plain;
}
function published_articles(PDO $pdo, int $limit = 10): array {
    $stmt = $pdo->prepare("SELECT a.*, c.name AS category_name, c.slug AS category_slug FROM articles a LEFT JOIN categories c ON c.id=a.category_id WHERE a.status='published' AND a.published_at <= NOW() ORDER BY a.published_at DESC LIMIT :lim");
    $stmt->bindValue(':lim', $limit, PDO::PARAM_INT); $stmt->execute(); return $stmt->fetchAll();
}
function article_url(array $article): string { return site_url('article/' . (int)$article['id'] . '/' . $article['slug']); }
function format_date(?string $date): string { return $date ? date('j F Y', strtotime($date)) : ''; }
function upload_image(array $file): ?string {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
    if ($file['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('The image could not be uploaded.');
    if ($file['size'] > 5 * 1024 * 1024) throw new RuntimeException('Images must be smaller than 5MB.');
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
    if (!isset($allowed[$mime])) throw new RuntimeException('Please upload a JPG, PNG or WebP image.');
    $dir = dirname(__DIR__) . '/uploads';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) throw new RuntimeException('Could not save the uploaded image.');
    return 'uploads/' . $name;
}
