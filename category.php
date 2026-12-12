<?php
require __DIR__ . '/includes/bootstrap.php';
$slug = (string)($_GET['slug'] ?? '');
$stmt=$pdo->prepare("SELECT * FROM categories WHERE slug=?"); $stmt->execute([$slug]); $category=$stmt->fetch();
if (!$category) { http_response_code(404); $pageTitle='Category not found'; require __DIR__.'/includes/header.php'; echo '<div class="wrap empty-welcome"><h1>Category not found</h1></div>'; require __DIR__.'/includes/footer.php'; exit; }
$stmt=$pdo->prepare("SELECT a.*,c.name category_name,c.slug category_slug FROM articles a LEFT JOIN categories c ON c.id=a.category_id WHERE a.category_id=? AND a.status='published' AND a.published_at<=NOW() ORDER BY a.published_at DESC");
$stmt->execute([$category['id']]); $articles=$stmt->fetchAll();
$pageTitle=$category['name']; require __DIR__.'/includes/header.php';
if ($slug === 'whats-on') {
    $demoEvents = [
        0 => [
            ['time'=>'10:00 AM','title'=>'Eastbourne Farmers’ Market','place'=>'The Enterprise Centre','type'=>'MARKET'],
            ['time'=>'6:30 PM','title'=>'Christmas Lights & Carols','place'=>'Grove Road','type'=>'COMMUNITY'],
        ],
        1 => [
            ['time'=>'11:00 AM','title'=>'Sunday Seafront Walk','place'=>'Meet at the Wish Tower','type'=>'OUTDOORS'],
        ],
        2 => [
            ['time'=>'7:00 PM','title'=>'Local History Talk: Eastbourne Through the Years','place'=>'The Beacon Centre','type'=>'TALK'],
        ],
        3 => [],
        4 => [
            ['time'=>'5:30 PM','title'=>'Community Choir Winter Concert','place'=>'All Saints’ Church','type'=>'MUSIC'],
        ],
        5 => [
            ['time'=>'9:00 AM','title'=>'Charity Coffee Morning','place'=>'The Fishermen’s Club','type'=>'FUNDRAISER'],
            ['time'=>'7:30 PM','title'=>'Live Comedy Night','place'=>'The Lamb Inn','type'=>'LIVE'],
        ],
        6 => [
            ['time'=>'10:30 AM','title'=>'Family Craft Workshop','place'=>'Eastbourne Library','type'=>'FAMILY'],
        ],
    ];
    $today = new DateTimeImmutable('today');
    ?>
    <div class="wrap content-wrap whats-on-page">
      <div class="whats-on-heading">
        <div><span class="eyebrow gold-text">YOUR WEEK IN EASTBOURNE</span><h1>What’s on</h1><p>Discover events, activities and things happening around town over the next seven days.</p></div>
        <div class="week-range"><span>NEXT 7 DAYS</span><strong><?= e($today->format('j')) ?>–<?= e($today->modify('+6 days')->format('j F')) ?></strong></div>
      </div>
      <div class="week-strip" aria-label="The next seven days">
        <?php for ($day=0; $day<7; $day++): $date=$today->modify('+' . $day . ' days'); ?>
          <a class="week-day<?= $day===0 ? ' is-today' : '' ?>" href="#day-<?= $day ?>"><span><?= e(strtoupper($date->format('D'))) ?></span><strong><?= e($date->format('j')) ?></strong><small><?= e($date->format('M')) ?></small></a>
        <?php endfor; ?>
      </div>
      <div class="demo-notice"><strong>DESIGN PREVIEW</strong><span>These are example events to demonstrate the calendar. They are not confirmed real events.</span></div>
      <div class="event-days">
        <?php for ($day=0; $day<7; $day++): $date=$today->modify('+' . $day . ' days'); $events=$demoEvents[$day] ?? []; ?>
          <section class="event-day" id="day-<?= $day ?>">
            <div class="event-date"><span><?= e(strtoupper($date->format('l'))) ?></span><strong><?= e($date->format('j')) ?></strong><small><?= e($date->format('F')) ?></small></div>
            <div class="event-list">
              <?php if ($events): foreach ($events as $event): ?>
                <article class="event-card"><div class="event-time"><?= e($event['time']) ?></div><div class="event-info"><span class="event-type"><?= e($event['type']) ?></span><h2><?= e($event['title']) ?></h2><p><?= e($event['place']) ?></p></div><span class="event-arrow" aria-hidden="true">↗</span></article>
              <?php endforeach; else: ?><div class="no-events">Nothing listed for this day just yet.</div><?php endif; ?>
            </div>
          </section>
        <?php endfor; ?>
      </div>
    </div>
    <?php require __DIR__.'/includes/footer.php'; return; }
?>
<div class="wrap content-wrap listing-page"><div class="section-heading"><div><span class="eyebrow">EASTBOURNE UPDATES</span><h1><?= e($category['name']) ?></h1><p><?= e($category['description']) ?></p></div></div>
<?php if ($articles): ?><div class="story-grid"><?php foreach($articles as $story): ?><article class="story-card"><a class="card-image" href="<?= e(article_url($story)) ?>"><?php if($story['image']): ?><img src="<?= e(site_url($story['image'])) ?>" alt="<?= e($story['image_alt'] ?: $story['title']) ?>"><?php else: ?><div class="image-placeholder small">EASTBOURNE</div><?php endif; ?></a><div class="card-body"><span class="eyebrow gold-text"><?= e($category['name']) ?></span><h3><a href="<?= e(article_url($story)) ?>"><?= e($story['title']) ?></a></h3><p><?= e($story['summary']) ?></p><div class="story-meta"><?= e(format_date($story['published_at'])) ?></div></div></article><?php endforeach; ?></div><?php else: ?><div class="notice">No stories have been published in this category yet.</div><?php endif; ?></div>
<?php require __DIR__.'/includes/footer.php'; ?>
