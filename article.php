<?php
require __DIR__ . '/includes/bootstrap.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT a.*,c.name category_name,c.slug category_slug FROM articles a LEFT JOIN categories c ON c.id=a.category_id WHERE a.id=? AND a.status='published' AND a.published_at<=NOW()");
$stmt->execute([$id]); $article = $stmt->fetch();
if (!$article) { http_response_code(404); $pageTitle='Story not found'; require __DIR__.'/includes/header.php'; echo '<div class="wrap empty-welcome"><h1>Story not found</h1><p>This story may have moved or is no longer available.</p><a class="text-link" href="'.e(site_url()).'">Back to the homepage →</a></div>'; require __DIR__.'/includes/footer.php'; exit; }
$pageTitle = $article['seo_title'] ?: $article['title'];
$metaDescription = $article['seo_description'] ?: $article['summary'];
require __DIR__ . '/includes/header.php';
?>
<div class="wrap article-wrap"><div class="breadcrumbs"><a href="<?= e(site_url()) ?>">Home</a> / <a href="<?= e(site_url('category/'.($article['category_slug'] ?: 'local-news'))) ?>"><?= e($article['category_name'] ?: 'Local News') ?></a></div>
<article class="article"><header class="article-header"><span class="eyebrow gold-text"><?= e($article['category_name'] ?: 'Local News') ?></span><h1><?= e($article['title']) ?></h1><p class="article-summary"><?= e($article['summary']) ?></p><div class="story-meta">Published <?= e(format_date($article['published_at'])) ?> <span>·</span> Eastbourne Updates</div></header>
<?php if ($article['image']): ?><figure class="article-hero"><img src="<?= e(site_url($article['image'])) ?>" alt="<?= e($article['image_alt'] ?: $article['title']) ?>"></figure><?php endif; ?>
<div class="article-content"><?= sanitize_article_html((string)$article['body']) ?></div>
<?php $authorName = setting('author') ?: 'Rob Schofield'; $authorRole = setting('author_role') ?: 'Founder & Editor'; ?>
<div class="article-end"><div class="article-byline"><span class="article-byline-rule" aria-hidden="true"></span><div><strong><?= e($authorName) ?></strong><small><?= e($authorRole) ?></small></div></div><p>Independent local news for Eastbourne.</p></div></article></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
