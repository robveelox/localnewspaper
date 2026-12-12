<?php
$pageTitle = $pageTitle ?? 'Eastbourne Updates';
$metaDescription = $metaDescription ?? 'Independent local news, community stories and useful updates from Eastbourne, East Sussex.';
$currentPath = trim((string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'), '/');
$currentCategorySlug = '';
if (preg_match('~^category/([^/]+)~', $currentPath, $pathMatch)) {
    $currentCategorySlug = $pathMatch[1];
} elseif (preg_match('~^article/[^/]+/~', $currentPath) && !empty($article['category_slug'])) {
    $currentCategorySlug = (string)$article['category_slug'];
}
$isHomePage = ($currentPath === '' || $currentPath === 'index.php');
$navCategories = $pdo->query("SELECT name,slug FROM categories ORDER BY sort_order")->fetchAll();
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
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(site_url('assets/style.css')) ?>">
</head>
<body>
<div class="topline"><div class="wrap topline-inner"><span>Independent local news for Eastbourne</span><span><?= date('l j F Y') ?></span></div></div>
<header class="site-header">
  <div class="wrap header-inner">
    <a class="brand" href="<?= e(site_url()) ?>" aria-label="Eastbourne Updates home">
      <span class="brand-words"><span class="brand-name">EASTBOURNE</span><span class="brand-second">UPDATES</span><small>INDEPENDENT LOCAL NEWS</small></span>
    </a>
    <button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false" aria-controls="primary-navigation"><span></span><span></span><span></span></button>
    <nav class="main-nav" id="primary-navigation" aria-label="Main navigation">
      <a href="<?= e(site_url()) ?>"<?= $isHomePage ? ' class="is-active" aria-current="page"' : '' ?>>Home</a>
      <?php foreach ($navCategories as $navCat): ?>
      <a href="<?= e(site_url('category/' . $navCat['slug'])) ?>"<?= $currentCategorySlug === $navCat['slug'] ? ' class="is-active" aria-current="page"' : '' ?>><?= e($navCat['name']) ?></a>
      <?php endforeach; ?>
      <a class="nav-submit" href="<?= e(site_url('submit-story')) ?>"<?= $currentPath === 'submit-story' || $currentPath === 'submit-story.php' ? ' aria-current="page"' : '' ?>>Send us a story <span aria-hidden="true">&rarr;</span></a>
    </nav>
  </div>
</header>
<main>
