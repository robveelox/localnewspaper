<?php
require __DIR__ . '/includes/bootstrap.php';
$articles = published_articles($pdo, 16);
$slides = array_slice($articles, 0, min(4, count($articles)));
$latest = array_slice($articles, count($slides));
$pageTitle = 'Latest local news';
$metaDescription = 'The latest news and stories from across Eastbourne.';
require __DIR__ . '/includes/header.php';
?>
<div class="home-wrap">
 <?php if ($slides): ?>
 <section class="top-stories" aria-label="Top stories">
  <div class="top-stories-bar"><span>TOP STORIES</span><span class="top-stories-line"></span><span class="top-stories-place">EASTBOURNE</span></div>
  <div class="story-slider" data-slider>
   <?php foreach ($slides as $i => $story): ?>
    <article class="slide<?= $i === 0 ? ' is-active' : '' ?>" data-slide="<?= $i ?>" aria-hidden="<?= $i === 0 ? 'false' : 'true' ?>">
     <a class="slide-image" href="<?= e(article_url($story)) ?>" tabindex="<?= $i === 0 ? '0' : '-1' ?>">
      <?php if ($story['image']): ?><img src="<?= e(site_url($story['image'])) ?>" alt="<?= e($story['image_alt'] ?: $story['title']) ?>"><?php else: ?><div class="image-placeholder">EASTBOURNE</div><?php endif; ?>
     </a>
     <div class="slide-shade"></div>
     <div class="slide-copy"><span class="slide-category"><?= e($story['category_name'] ?: 'Local News') ?></span><h1><a href="<?= e(article_url($story)) ?>"><?= e($story['title']) ?></a></h1>
      <?php if (!empty($story['summary'])): ?><p><?= e($story['summary']) ?></p><?php endif; ?>
      <div class="slide-meta"><?= e(format_date($story['published_at'])) ?> <span>•</span> Eastbourne</div>
      <a class="slide-read" href="<?= e(article_url($story)) ?>">Read story <span>↗</span></a>
     </div>
    </article>
   <?php endforeach; ?>
   <?php if (count($slides) > 1): ?>
    <div class="slider-controls"><button type="button" class="slider-arrow slider-prev" aria-label="Previous story">←</button><div class="slider-dots" aria-label="Choose a top story"><?php foreach ($slides as $i => $story): ?><button type="button" class="slider-dot<?= $i === 0 ? ' is-active' : '' ?>" data-go="<?= $i ?>" aria-label="Show story <?= $i + 1 ?>" aria-current="<?= $i === 0 ? 'true' : 'false' ?>"></button><?php endforeach; ?></div><button type="button" class="slider-arrow slider-next" aria-label="Next story">→</button></div>
   <?php endif; ?>
  </div>
 </section>
 <?php else: ?>
 <section class="empty-home"><span class="empty-kicker">EASTBOURNE</span><h1>Local stories, coming into focus.</h1><p>Check back soon for the latest updates from around town.</p></section>
 <?php endif; ?>

 <?php if ($latest): ?>
 <section class="latest-section">
  <div class="latest-heading"><div><span class="section-kicker">FRESH FROM THE TOWN</span><h2>Latest stories</h2></div><form class="home-search" action="<?= e(site_url('search.php')) ?>"><input type="search" name="q" placeholder="Search stories" aria-label="Search stories"><button type="submit" aria-label="Search">⌕</button></form></div>
  <div class="latest-grid">
   <?php foreach ($latest as $story): ?>
    <article class="latest-card">
     <a class="latest-image" href="<?= e(article_url($story)) ?>"><?php if ($story['image']): ?><img src="<?= e(site_url($story['image'])) ?>" alt="<?= e($story['image_alt'] ?: $story['title']) ?>"><?php else: ?><div class="image-placeholder small">EASTBOURNE</div><?php endif; ?></a>
     <div class="latest-card-copy"><span class="latest-category"><?= e($story['category_name'] ?: 'Local News') ?></span><h3><a href="<?= e(article_url($story)) ?>"><?= e($story['title']) ?></a></h3><?php if (!empty($story['summary'])): ?><p><?= e($story['summary']) ?></p><?php endif; ?><time class="latest-date" datetime="<?= e(date('c', strtotime($story['published_at']))) ?>"><?= e(format_date($story['published_at'])) ?></time></div>
    </article>
   <?php endforeach; ?>
  </div>
 </section>
 <?php elseif ($slides): ?>
 <section class="latest-section latest-empty"><div class="latest-heading"><div><span class="section-kicker">MORE FROM EASTBOURNE</span><h2>Latest stories</h2></div></div><p>You're all caught up. More local stories coming soon.</p></section>
 <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
