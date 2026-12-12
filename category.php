<?php
require __DIR__ . '/includes/bootstrap.php';
$slug = (string)($_GET['slug'] ?? '');
$stmt=$pdo->prepare("SELECT * FROM categories WHERE slug=?"); $stmt->execute([$slug]); $category=$stmt->fetch();
if (!$category) { http_response_code(404); $pageTitle='Category not found'; require __DIR__.'/includes/header.php'; echo '<div class="wrap empty-welcome"><h1>Category not found</h1></div>'; require __DIR__.'/includes/footer.php'; exit; }
$stmt=$pdo->prepare("SELECT a.*,c.name category_name,c.slug category_slug FROM articles a LEFT JOIN categories c ON c.id=a.category_id WHERE a.category_id=? AND a.status='published' AND a.published_at<=NOW() ORDER BY a.published_at DESC");
$stmt->execute([$category['id']]); $articles=$stmt->fetchAll();
$pageTitle=$category['name']; require __DIR__.'/includes/header.php';
if ($slug === 'whats-on') {
    // Demonstration content only. Replace these examples with verified event submissions before launch.
    $demoEvents = [
        0 => [
            ['time'=>'10:00 AM','title'=>'Eastbourne Farmers’ Market','place'=>'The Enterprise Centre','type'=>'MARKET','description'=>'Browse independent traders, local produce and handmade goods in this example community market listing.','price'=>'Free entry','extra'=>'Allow time to explore the stalls and support local makers.'],
            ['time'=>'6:30 PM','title'=>'Christmas Lights & Carols','place'=>'Grove Road','type'=>'COMMUNITY','description'=>'An illustrative festive gathering with seasonal music and a community lights moment.','price'=>'Free','extra'=>'Families welcome. Please check local arrangements before travelling.'],
        ],
        1 => [
            ['time'=>'11:00 AM','title'=>'Sunday Seafront Walk','place'=>'Meet at the Wish Tower','type'=>'OUTDOORS','description'=>'A relaxed guided walk along the seafront, with time to enjoy the views and learn a little about the town.','price'=>'Free','extra'=>'Comfortable shoes and weather-appropriate clothing recommended.'],
        ],
        2 => [
            ['time'=>'7:00 PM','title'=>'Local History Talk: Eastbourne Through the Years','place'=>'The Beacon Centre','type'=>'TALK','description'=>'A sample evening talk exploring Eastbourne’s changing streets, landmarks and local stories.','price'=>'£5 suggested donation','extra'=>'Illustrative listing — organiser and ticket details are not confirmed.'],
        ],
        3 => [],
        4 => [
            ['time'=>'5:30 PM','title'=>'Community Choir Winter Concert','place'=>'All Saints’ Church','type'=>'MUSIC','description'=>'An example seasonal performance featuring familiar songs and local voices.','price'=>'£8 / concessions','extra'=>'Doors open shortly before the advertised start time.'],
        ],
        5 => [
            ['time'=>'9:00 AM','title'=>'Charity Coffee Morning','place'=>'The Fishermen’s Club','type'=>'FUNDRAISER','description'=>'Coffee, homemade cakes and a friendly catch-up in support of a local cause.','price'=>'Donations welcome','extra'=>'The charity and beneficiary are placeholders for this design preview.'],
            ['time'=>'7:30 PM','title'=>'Live Comedy Night','place'=>'The Lamb Inn','type'=>'LIVE','description'=>'A sample night of live stand-up comedy in an intimate local venue.','price'=>'From £10','extra'=>'Booking information would appear here once confirmed by the organiser.'],
        ],
        6 => [
            ['time'=>'10:30 AM','title'=>'Family Craft Workshop','place'=>'Eastbourne Library','type'=>'FAMILY','description'=>'A creative drop-in session for families, with a simple hands-on activity.','price'=>'Free','extra'=>'Suitable ages and booking requirements would be confirmed by the venue.'],
        ],
    ];
    $today = new DateTimeImmutable('today');
    $futureEvents = [
        ['offset'=>10,'time'=>'10:00 AM','title'=>'Independent Makers’ Fair','place'=>'The Welcome Building','type'=>'MARKET','description'=>'A sample fair celebrating independent makers, artists and small local businesses.','price'=>'Free entry'],
        ['offset'=>15,'time'=>'7:00 PM','title'=>'Eastbourne Open Mic Night','place'=>'The Dolphin','type'=>'LIVE','description'=>'An illustrative evening of music, spoken word and local performance.','price'=>'Free entry'],
        ['offset'=>22,'time'=>'11:00 AM','title'=>'Family Beach Clean','place'=>'Western Lawns','type'=>'COMMUNITY','description'=>'A future example volunteer event bringing people together to care for the coastline.','price'=>'Free'],
        ['offset'=>29,'time'=>'6:00 PM','title'=>'Local Photography Exhibition','place'=>'Towner Eastbourne','type'=>'ARTS','description'=>'A sample exhibition evening showcasing photography inspired by Eastbourne and the surrounding area.','price'=>'Check venue'],
    ];
    ?>
    <div class="wrap content-wrap whats-on-page">
      <div class="whats-on-heading">
        <div><span class="eyebrow gold-text">YOUR GUIDE TO THE TOWN</span><h1>What’s on</h1><p>Find events, activities and things happening around Eastbourne — this week and further ahead.</p></div>
        <div class="week-range"><span>THE NEXT 7 DAYS</span><strong><?= e($today->format('j')) ?>–<?= e($today->modify('+6 days')->format('j F')) ?></strong></div>
      </div>
      <div class="week-strip" aria-label="The next seven days">
        <?php for ($day=0; $day<7; $day++): $date=$today->modify('+' . $day . ' days'); ?>
          <button class="week-day<?= $day===0 ? ' is-selected is-today' : '' ?>" type="button" data-day-select="<?= $day ?>" aria-controls="day-<?= $day ?>" aria-pressed="<?= $day===0 ? 'true' : 'false' ?>"><span><?= e(strtoupper($date->format('D'))) ?></span><strong><?= e($date->format('j')) ?></strong><small><?= e($date->format('M')) ?></small></button>
        <?php endfor; ?>
      </div>
      <div class="demo-notice"><strong>DESIGN PREVIEW</strong><span>All events shown are fictional examples to demonstrate the layout. They are not confirmed real events.</span></div>
      <div class="event-days" aria-live="polite">
        <?php for ($day=0; $day<7; $day++): $date=$today->modify('+' . $day . ' days'); $events=$demoEvents[$day] ?? []; ?>
          <section class="event-day" id="day-<?= $day ?>" data-day-panel="<?= $day ?>"<?= $day===0 ? '' : ' hidden' ?>>
            <div class="event-date"><span><?= e(strtoupper($date->format('l'))) ?></span><strong><?= e($date->format('j')) ?></strong><small><?= e($date->format('F')) ?></small></div>
            <div class="event-list">
              <?php if ($events): foreach ($events as $event): ?>
                <details class="event-card">
                  <summary class="event-summary"><span class="event-time"><?= e($event['time']) ?></span><span class="event-info"><span class="event-type"><?= e($event['type']) ?></span><span class="event-title"><?= e($event['title']) ?></span><span class="event-place"><?= e($event['place']) ?></span></span><span class="event-arrow" aria-hidden="true">+</span>
                  </summary>
                  <div class="event-details"><p><?= e($event['description']) ?></p><div class="event-detail-meta"><span><b>Where</b><?= e($event['place']) ?></span><span><b>When</b><?= e($date->format('l j F')) ?> · <?= e($event['time']) ?></span><span><b>Entry</b><?= e($event['price']) ?></span></div><p class="event-extra"><?= e($event['extra']) ?></p></div>
                </details>
              <?php endforeach; else: ?><div class="no-events">Nothing listed for this day just yet.</div><?php endif; ?>
            </div>
          </section>
        <?php endfor; ?>
      </div>
      <section class="coming-up-section" aria-labelledby="coming-up-title">
        <div class="coming-up-heading"><div><span class="eyebrow gold-text">PLAN A LITTLE FURTHER AHEAD</span><h2 id="coming-up-title">Coming up later</h2><p>More dates beyond this week, all in one quick-to-scan list.</p></div><span class="coming-up-note">BEYOND THE NEXT 7 DAYS</span></div>
        <div class="future-event-list">
          <?php foreach ($futureEvents as $event): $futureDate=$today->modify('+' . $event['offset'] . ' days'); ?>
            <details class="future-event">
              <summary><span class="future-date"><b><?= e($futureDate->format('j')) ?></b><small><?= e(strtoupper($futureDate->format('M'))) ?></small></span><span class="future-main"><small><?= e(strtoupper($futureDate->format('l'))) ?> · <?= e($event['time']) ?> · <?= e($event['type']) ?></small><strong><?= e($event['title']) ?></strong><span><?= e($event['place']) ?></span></span><span class="future-toggle" aria-hidden="true">+</span></summary>
              <div class="future-details"><p><?= e($event['description']) ?></p><span><b>Entry:</b> <?= e($event['price']) ?></span></div>
            </details>
          <?php endforeach; ?>
        </div>
      </section>
    </div>
    <script>
    (() => {
      const dayButtons = document.querySelectorAll('[data-day-select]');
      const dayPanels = document.querySelectorAll('[data-day-panel]');
      dayButtons.forEach((button) => {
        button.addEventListener('click', () => {
          const selectedDay = button.dataset.daySelect;
          dayButtons.forEach((item) => {
            const active = item === button;
            item.classList.toggle('is-selected', active);
            item.setAttribute('aria-pressed', active ? 'true' : 'false');
          });
          dayPanels.forEach((panel) => {
            panel.hidden = panel.dataset.dayPanel !== selectedDay;
          });
        });
      });
    })();
    </script>
    <?php require __DIR__.'/includes/footer.php'; return; }
?>
<div class="wrap content-wrap listing-page"><div class="section-heading"><div><span class="eyebrow">EASTBOURNE UPDATES</span><h1><?= e($category['name']) ?></h1><p><?= e($category['description']) ?></p></div></div>
<?php if ($articles): ?><div class="story-grid"><?php foreach($articles as $story): ?><article class="story-card"><a class="card-image" href="<?= e(article_url($story)) ?>"><?php if($story['image']): ?><img src="<?= e(site_url($story['image'])) ?>" alt="<?= e($story['image_alt'] ?: $story['title']) ?>"><?php else: ?><div class="image-placeholder small">EASTBOURNE</div><?php endif; ?></a><div class="card-body"><span class="eyebrow gold-text"><?= e($category['name']) ?></span><h3><a href="<?= e(article_url($story)) ?>"><?= e($story['title']) ?></a></h3><p><?= e($story['summary']) ?></p><div class="story-meta"><?= e(format_date($story['published_at'])) ?></div></div></article><?php endforeach; ?></div><?php else: ?><div class="notice">No stories have been published in this category yet.</div><?php endif; ?></div>
<?php require __DIR__.'/includes/footer.php'; ?>
