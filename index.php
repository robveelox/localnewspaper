<?php
require __DIR__ . '/includes/bootstrap.php';
$articles = published_articles($pdo, 13);
$featured = $articles[0] ?? null;
$rest = array_slice($articles, 1);
$pageTitle = 'Local news and community updates';
require __DIR__ . '/includes/header.php';
?>
<section class="hero-band"><div class="wrap hero-copy"><span class="eyebrow">YOUR TOWN. YOUR STORIES.</span><h1>Eastbourne, <em>up to date.</em></h1><p>Local news, community stories and the things happening around our town.</p></div></section>
<div class="wrap content-wrap">
 <?php if ($featured): ?>
 <section class="lead-story">
  <a class="lead-image" href="<?= e(article_url($featured)) ?>"><?php if ($featured['image']): ?><img src="<?= e(site_url($featured['image'])) ?>" alt="<?= e($featured['image_alt'] ?: $featured['title']) ?>"><?php else: ?><div class="image-placeholder">EASTBOURNE UPDATES</div><?php endif; ?></a>
  <div class="lead-copy"><span class="eyebrow gold-text"><?= e($featured['category_name'] ?: 'Local News') ?></span><h2><a href="<?= e(article_url($featured)) ?>"><?= e($featured['title']) ?></a></h2><p><?= e($featured['summary']) ?></p><div class="story-meta"><?= e(format_date($featured['published_at'])) ?> <span>·</span> Eastbourne</div><a class="text-link" href="<?= e(article_url($featured)) ?>">Read the story <span>→</span></a></div>
 </section>
 <?php else: ?>
 <section class="empty-welcome"><span class="eyebrow gold-text">WELCOME TO EASTBOURNE UPDATES</span><h2>Stories from the town we call home.</h2><p>We're getting ready to share local news, community updates and useful information from across Eastbourne.</p><p class="muted">The latest stories will appear here once published.</p></section>
 <?php endif; ?>
 <section class="section-heading"><div><span class="eyebrow">WHAT'S HAPPENING</span><h2>Latest updates</h2></div><form class="search-form" action="<?= e(site_url('search.php')) ?>"><input type="search" name="q" placeholder="Search Eastbourne news" aria-label="Search"><button aria-label="Search">⌕</button></form></section>
 <?php if ($rest): ?><div class="story-grid"><?php foreach ($rest as $story): ?><article class="story-card"><a class="card-image" href="<?= e(article_url($story)) ?>"><?php if ($story['image']): ?><img src="<?= e(site_url($story['image'])) ?>" alt="<?= e($story['image_alt'] ?: $story['title']) ?>"><?php else: ?><div class="image-placeholder small">EASTBOURNE</div><?php endif; ?></a><div class="card-body"><span class="eyebrow gold-text"><?= e($story['category_name'] ?: 'Local News') ?></span><h3><a href="<?= e(article_url($story)) ?>"><?= e($story['title']) ?></a></h3><p><?= e($story['summary']) ?></p><div class="story-meta"><?= e(format_date($story['published_at'])) ?></div></div></article><?php endforeach; ?></div><?php elseif (!$featured): ?><div class="notice">There are no published stories just yet. Please check back soon.</div><?php endif; ?>
 <section class="town-cta"><div><span class="eyebrow">HAVE A STORY?</span><h2>Something happening in Eastbourne?</h2><p>Tell us about a local story, community project or event we should know about.</p></div><a class="button button-light" href="<?= e(site_url('submit-story.php')) ?>">Send us a story</a></section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
