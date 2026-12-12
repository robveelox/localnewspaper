<?php
require __DIR__ . '/includes/bootstrap.php';
$q=trim((string)($_GET['q'] ?? '')); $results=[];
if ($q !== '') { $stmt=$pdo->prepare("SELECT a.*,c.name category_name,c.slug category_slug FROM articles a LEFT JOIN categories c ON c.id=a.category_id WHERE a.status='published' AND a.published_at<=NOW() AND (a.title LIKE ? OR a.summary LIKE ? OR a.body LIKE ?) ORDER BY a.published_at DESC LIMIT 50"); $term='%'.$q.'%'; $stmt->execute([$term,$term,$term]); $results=$stmt->fetchAll(); }
$pageTitle='Search'; require __DIR__.'/includes/header.php';
?>
<div class="wrap content-wrap listing-page"><div class="section-heading"><div><span class="eyebrow">FIND A STORY</span><h1>Search Eastbourne Updates</h1></div></div><form class="search-large" action="search.php"><input type="search" name="q" value="<?= e($q) ?>" placeholder="What are you looking for?"><button class="button">Search</button></form>
<?php if($q!==''): ?><p class="muted"><?= count($results) ?> result(s) for “<?= e($q) ?>”</p><?php if($results): ?><div class="story-grid"><?php foreach($results as $story): ?><article class="story-card"><div class="card-body"><span class="eyebrow gold-text"><?= e($story['category_name'] ?: 'Local News') ?></span><h3><a href="<?= e(article_url($story)) ?>"><?= e($story['title']) ?></a></h3><p><?= e($story['summary']) ?></p><div class="story-meta"><?= e(format_date($story['published_at'])) ?></div></div></article><?php endforeach; ?></div><?php else: ?><div class="notice">No matching stories found. Try a different search.</div><?php endif; ?><?php endif; ?></div>
<?php require __DIR__.'/includes/footer.php'; ?>
