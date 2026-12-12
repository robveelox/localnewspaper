<?php
$adminCurrent = basename($_SERVER['PHP_SELF'] ?? '');
$adminNewSubmissions = (int)$pdo->query("SELECT COUNT(*) FROM story_submissions WHERE status='new'")->fetchColumn();
$adminLinks = [
    ['index.php','Dashboard','grid'],
    ['article-edit.php','Write a story','pen'],
    ['events.php','Manage events','calendar'],
    ['event-import.php','Import events','download'],
    ['submissions.php','Story submissions','inbox'],
];
?>
<nav class="admin-global-nav" aria-label="Admin navigation">
  <div class="admin-global-nav-inner">
    <span class="admin-nav-label">WORKSPACE</span>
    <?php foreach ($adminLinks as [$href,$label,$icon]): $active = $adminCurrent === $href || ($href === 'events.php' && $adminCurrent === 'event-edit.php'); ?>
      <a href="<?=e($href)?>" class="<?= $active ? 'is-active' : '' ?>"<?= $active ? ' aria-current="page"' : '' ?>>
        <span class="admin-nav-symbol" aria-hidden="true"><?= ['grid'=>'▦','pen'=>'✎','calendar'=>'▦','download'=>'↓','inbox'=>'▤'][$icon] ?></span>
        <?=e($label)?>
        <?php if ($href === 'submissions.php' && $adminNewSubmissions): ?><span class="admin-nav-count"><?=$adminNewSubmissions?></span><?php endif; ?>
      </a>
    <?php endforeach; ?>
    <span class="admin-nav-spacer"></span>
    <a href="<?=e(site_url())?>" target="_blank" rel="noopener">View website <span aria-hidden="true">↗</span></a>
  </div>
</nav>
