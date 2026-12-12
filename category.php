<?php
require __DIR__ . '/includes/bootstrap.php';
$slug = (string)($_GET['slug'] ?? '');
$stmt = $pdo->prepare('SELECT * FROM categories WHERE slug = ?');
$stmt->execute([$slug]);
$category = $stmt->fetch();
if (!$category) {
    http_response_code(404); $pageTitle = 'Category not found'; require __DIR__ . '/includes/header.php';
    echo '<div class="wrap empty-welcome"><h1>Category not found</h1></div>';
    require __DIR__ . '/includes/footer.php'; exit;
}
if ($slug === 'whats-on') {
    $today = new DateTimeImmutable('today');
    $weekEnd = $today->modify('+6 days')->format('Y-m-d');
    $todayString = $today->format('Y-m-d');
    $stmt = $pdo->prepare("SELECT * FROM events WHERE status='published' AND event_date >= ? ORDER BY event_date ASC, start_time IS NULL, start_time ASC, title ASC");
    $stmt->execute([$todayString]);
    $allEvents = $stmt->fetchAll();
    $eventsByDate = [];
    $futureEvents = [];
    $hasDemoEvents = false;
    foreach ($allEvents as $event) {
        if ((int)$event['is_demo'] === 1) $hasDemoEvents = true;
        $dateKey = $event['event_date'];
        if ($dateKey <= $weekEnd) $eventsByDate[$dateKey][] = $event;
        else $futureEvents[] = $event;
    }
    $pageTitle = 'What’s on';
    require __DIR__ . '/includes/header.php';
    ?>
    <div class="wrap content-wrap whats-on-page">
      <div class="whats-on-heading">
        <div><span class="eyebrow gold-text">YOUR GUIDE TO THE TOWN</span><h1>What’s on</h1><p>Find events, activities and things happening around Eastbourne — this week and further ahead.</p></div>
        <div class="week-range"><span>THE NEXT 7 DAYS</span><strong><?= e($today->format('j')) ?>–<?= e($today->modify('+6 days')->format('j F')) ?></strong></div>
      </div>
      <div class="week-strip" aria-label="The next seven days">
        <?php for ($day = 0; $day < 7; $day++): $date = $today->modify('+' . $day . ' days'); $key = $date->format('Y-m-d'); ?>
          <button class="week-day<?= $day === 0 ? ' is-selected' : '' ?><?= $day === 0 ? ' is-today' : '' ?>" type="button" data-day-select="<?= e($key) ?>" aria-controls="selected-day-events" aria-pressed="<?= $day === 0 ? 'true' : 'false' ?>"><span><?= e(strtoupper($date->format('D'))) ?></span><strong><?= e($date->format('j')) ?></strong><small><?= e($date->format('M')) ?></small></button>
        <?php endfor; ?>
      </div>
      <?php if ($hasDemoEvents): ?><div class="demo-notice"><strong>SAMPLE LISTINGS</strong><span>Events marked as sample are fictional examples for testing the calendar and are not confirmed real events.</span></div><?php endif; ?>
      <section class="selected-day-section" id="selected-day-events" aria-live="polite">
        <?php for ($day = 0; $day < 7; $day++): $date = $today->modify('+' . $day . ' days'); $key = $date->format('Y-m-d'); $events = $eventsByDate[$key] ?? []; ?>
          <div class="event-day<?= $day === 0 ? ' is-visible' : '' ?>" data-day-panel="<?= e($key) ?>"<?= $day === 0 ? '' : ' hidden' ?>>
            <div class="event-day-heading"><span class="eyebrow gold-text"><?= $day === 0 ? 'TODAY' : e(strtoupper($date->format('l'))) ?></span><h2><?= e($date->format('j F Y')) ?></h2></div>
            <?php if ($events): ?><div class="event-list">
              <?php foreach ($events as $event): ?>
                <details class="event-card">
                  <summary class="event-summary"><span class="event-time"><?= e($event['start_time'] ? date('g:i A', strtotime($event['start_time'])) : 'Time TBC') ?></span><span class="event-info"><span class="event-type"><?= e(strtoupper($event['event_type'] ?: 'EVENT')) ?><?= (int)$event['is_demo'] === 1 ? ' · SAMPLE' : '' ?></span><span class="event-title"><?= e($event['title']) ?></span><span class="event-place"><?= e($event['venue']) ?><?= $event['location'] ? ' · ' . e($event['location']) : '' ?></span></span><span class="event-arrow" aria-hidden="true">+</span></summary>
                  <div class="event-details"><p><?= nl2br(e($event['description'])) ?></p><div class="event-detail-meta"><span><b>Where</b><?= e($event['venue']) ?><?= $event['location'] ? ', ' . e($event['location']) : '' ?></span><span><b>When</b><?= e($date->format('l j F')) ?><?= $event['start_time'] ? ' · ' . e(date('g:i A', strtotime($event['start_time']))) : '' ?><?= $event['end_time'] ? ' – ' . e(date('g:i A', strtotime($event['end_time']))) : '' ?></span><span><b>Entry</b><?= e($event['entry_info'] ?: 'Please check with the organiser') ?></span><?php if ($event['organizer']): ?><span><b>Organiser</b><?= e($event['organizer']) ?></span><?php endif; ?></div>
                    <?php if ($event['extra_info']): ?><p class="event-extra"><?= nl2br(e($event['extra_info'])) ?></p><?php endif; ?>
                    <?php if ($event['booking_url']): ?><p class="event-booking"><a href="<?= e($event['booking_url']) ?>" target="_blank" rel="noopener noreferrer">Booking and further information ↗</a></p><?php endif; ?>
                  </div>
                </details>
              <?php endforeach; ?>
            </div><?php else: ?><div class="no-events">Nothing listed for this day just yet. Check back soon.</div><?php endif; ?>
          </div>
        <?php endfor; ?>
      </section>
      <?php if ($futureEvents): ?>
      <section class="coming-up-section" aria-labelledby="coming-up-title">
        <div class="coming-up-heading"><div><span class="eyebrow gold-text">PLAN A LITTLE FURTHER AHEAD</span><h2 id="coming-up-title">Coming up later</h2><p>More events beyond the next seven days.</p></div><span class="coming-up-note">FUTURE DATES</span></div>
        <div class="future-event-list">
          <?php foreach ($futureEvents as $event): $futureDate = new DateTimeImmutable($event['event_date']); ?>
            <details class="future-event"><summary><span class="future-date"><b><?= e($futureDate->format('j')) ?></b><small><?= e(strtoupper($futureDate->format('M'))) ?></small></span><span class="future-main"><small><?= e(strtoupper($futureDate->format('l'))) ?> · <?= e($event['start_time'] ? date('g:i A', strtotime($event['start_time'])) : 'TIME TBC') ?> · <?= e(strtoupper($event['event_type'] ?: 'EVENT')) ?><?= (int)$event['is_demo'] === 1 ? ' · SAMPLE' : '' ?></small><strong><?= e($event['title']) ?></strong><span><?= e($event['venue']) ?></span></span><span class="future-toggle" aria-hidden="true">+</span></summary>
              <div class="future-details"><p><?= nl2br(e($event['description'])) ?></p><span><b>Entry:</b> <?= e($event['entry_info'] ?: 'Please check with the organiser') ?></span><?php if ($event['booking_url']): ?><p><a href="<?= e($event['booking_url']) ?>" target="_blank" rel="noopener noreferrer">Booking and further information ↗</a></p><?php endif; ?></div>
            </details>
          <?php endforeach; ?>
        </div>
      </section>
      <?php endif; ?>
    </div>
    <script>
    (() => {
      const buttons = document.querySelectorAll('[data-day-select]');
      const panels = document.querySelectorAll('[data-day-panel]');
      buttons.forEach((button) => button.addEventListener('click', () => {
        const selected = button.dataset.daySelect;
        buttons.forEach((item) => { const active = item === button; item.classList.toggle('is-selected', active); item.setAttribute('aria-pressed', active ? 'true' : 'false'); });
        panels.forEach((panel) => { panel.hidden = panel.dataset.dayPanel !== selected; });
      }));
    })();
    </script>
    <?php require __DIR__ . '/includes/footer.php'; exit;
}
$stmt = $pdo->prepare("SELECT a.*,c.name category_name,c.slug category_slug FROM articles a LEFT JOIN categories c ON c.id=a.category_id WHERE a.category_id=? AND a.status='published' AND a.published_at<=NOW() ORDER BY a.published_at DESC");
$stmt->execute([$category['id']]); $articles = $stmt->fetchAll();
$pageTitle = $category['name']; require __DIR__ . '/includes/header.php';
?>
<div class="wrap content-wrap listing-page"><div class="section-heading"><div><span class="eyebrow">EASTBOURNE UPDATES</span><h1><?= e($category['name']) ?></h1><p><?= e($category['description']) ?></p></div></div>
<?php if ($articles): ?><div class="story-grid"><?php foreach ($articles as $story): ?><article class="story-card"><a class="card-image" href="<?= e(article_url($story)) ?>"><?php if ($story['image']): ?><img src="<?= e(site_url($story['image'])) ?>" alt="<?= e($story['image_alt'] ?: $story['title']) ?>"><?php else: ?><span class="image-placeholder">EASTBOURNE UPDATES</span><?php endif; ?></a><div class="card-body"><span class="eyebrow"><?= e($category['name']) ?></span><h3><a href="<?= e(article_url($story)) ?>"><?= e($story['title']) ?></a></h3><p><?= e($story['summary']) ?></p><div class="story-meta"><?= e(format_date($story['published_at'])) ?></div></div></article><?php endforeach; ?></div><?php else: ?><div class="empty-welcome"><h2>Stories coming soon</h2><p>There are no published stories in this section just yet. Please check back shortly.</p></div><?php endif; ?></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
