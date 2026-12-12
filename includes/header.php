<?php
$pageTitle = $pageTitle ?? 'Eastbourne Updates';
$metaDescription = $metaDescription ?? 'Independent local news, community stories and useful updates from Eastbourne, East Sussex.';
?>
<!doctype html>
<html lang="en-GB">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | <?= e(setting('name')) ?></title>
<meta name="description" content="<?= e($metaDescription) ?>">
<meta name="theme-color" content="#102b49">
<link rel="canonical" href="<?= e(site_url(trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/'))) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Newsreader:opsz,wght@6..72,600;6..72,700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(site_url('assets/style.css')) ?>">
</head>
<body>
<div class="topline"><div class="wrap topline-inner"><span>Independent local news for Eastbourne</span><span><?= date('l j F Y') ?></span></div></div>
<header class="site-header">
  <div class="wrap header-inner">
    <a class="brand" href="<?= e(site_url()) ?>" aria-label="Eastbourne Updates home"><span class="brand-words"><span class="brand-name">EASTBOURNE</span><span class="brand-second">UPDATES<span class="brand-rule"></span></span><small>INDEPENDENT LOCAL NEWS</small></span></a>
    <button class="menu-toggle" aria-label="Open menu" aria-expanded="false">☰</button>
    <nav class="main-nav">
      <a href="<?= e(site_url()) ?>">Home</a>
      <?php foreach ($pdo->query("SELECT name,slug FROM categories ORDER BY sort_order")->fetchAll() as $navCat): ?>
      <a href="<?= e(site_url('category/' . $navCat['slug'])) ?>"><?= e($navCat['name']) ?></a>
      <?php endforeach; ?>
      <a class="nav-submit" href="<?= e(site_url('submit-story')) ?>">Send us a story</a>
    </nav>
  </div>
</header>
<main>
