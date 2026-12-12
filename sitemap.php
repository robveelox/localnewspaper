<?php
require __DIR__ . '/includes/bootstrap.php';
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
 <url><loc><?= htmlspecialchars(site_url(), ENT_XML1, 'UTF-8') ?></loc></url>
 <?php foreach ($pdo->query("SELECT id,slug,published_at FROM articles WHERE status='published' AND published_at<=NOW() ORDER BY published_at DESC") as $a): ?>
 <url><loc><?= htmlspecialchars(site_url('article/'.$a['id'].'/'.$a['slug']), ENT_XML1, 'UTF-8') ?></loc><lastmod><?= date('Y-m-d', strtotime($a['published_at'])) ?></lastmod></url>
 <?php endforeach; ?>
 <?php foreach ($pdo->query("SELECT slug FROM categories ORDER BY sort_order") as $c): ?>
 <url><loc><?= htmlspecialchars(site_url('category/'.$c['slug']), ENT_XML1, 'UTF-8') ?></loc></url>
 <?php endforeach; ?>
</urlset>
