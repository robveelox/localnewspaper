<?php
require __DIR__ . '/includes/bootstrap.php';
$slug = (string)($_GET['slug'] ?? '');
$stmt=$pdo->prepare("SELECT * FROM categories WHERE slug=?"); $stmt->execute([$slug]); $category=$stmt->fetch();
if (!$category) { http_response_code(404); $pageTitle='Category not found'; require __DIR__.'/includes/header.php'; echo '<div class="wrap empty-welcome"><h1>Category not found</h1></div>'; require __DIR__.'/includes/footer.php'; exit; }
$stmt=$pdo->prepare("SELECT a.*,c.name category_name,c.slug category_slug FROM articles a LEFT JOIN categories c ON c.id=a.category_id WHERE a.category_id=? AND a.status='published' AND a.published_at<=NOW() ORDER BY a.published_at DESC");
$stmt->execute([$category['id']]); $articles=$stmt->fetchAll();
$pageTitle=$category['name']; require __DIR__.'/includes/header.php';
?>
<div class="wrap content-wrap listing-page"><div class="section-heading"><div><span class="eyebrow">EASTBOURNE UPDATES</span><h1><?= e($category['name']) ?></h1><p><?= e($category['description']) ?></p></div></div>
<?php if ($articles): ?><div class="story-grid"><?php foreach($articles as $story): ?><article class="story-card"><a class="card-image" href="<?= e(article_url($story)) ?>"><?php if($story['image']): ?><img src="<?= e(site_url($story['image'])) ?>" alt="<?= e($story['image_alt'] ?: $story['title']) ?>"><?php else: ?><div class="image-placeholder small">EASTBOURNE</div><?php endif; ?></a><div class="card-body"><span class="eyebrow gold-text"><?= e($category['name']) ?></span><h3><a href="<?= e(article_url($story)) ?>"><?= e($story['title']) ?></a></h3><p><?= e($story['summary']) ?></p><div class="story-meta"><?= e(format_date($story['published_at'])) ?></div></div></article><?php endforeach; ?></div><?php else: ?><div class="notice">No stories have been published in this category yet.</div><?php endif; ?></div>
<?php require __DIR__.'/includes/footer.php'; ?>
