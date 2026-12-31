<?php
$currentPage = $currentPage ?? 'home';
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (empty($_SESSION['uscinemas_form_token'])) { $_SESSION['uscinemas_form_token'] = bin2hex(random_bytes(32)); }
$navigation = [
    ['key' => 'home', 'label' => 'Home', 'href' => 'index.php'],
    ['key' => 'gallery', 'label' => 'Gallery', 'href' => 'gallery.php'],
    ['key' => 'franchise', 'label' => 'Franchise', 'href' => 'franchise.php'],
    ['key' => 'developers', 'label' => 'Developers', 'href' => 'developers.php'],
    ['key' => 'bulk', 'label' => 'Bulk Booking', 'href' => 'bulk-booking.php'],
    ['key' => 'about', 'label' => 'About Us', 'href' => 'about-us.php'],
    ['key' => 'contact', 'label' => 'Contact Us', 'href' => 'contact-us.php'],
];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0c0c0e">
  <meta name="description" content="<?= htmlspecialchars($pageDescription ?? 'Discover the US Cinemas experience in Indirapuram.', ENT_QUOTES, 'UTF-8') ?>">
  <title><?= htmlspecialchars($pageTitle ?? 'US Cinemas', ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&display=swap" rel="stylesheet">
  <link rel="icon" href="assets/images/us-cinemas-logo.png">
  <link rel="stylesheet" href="assets/css/site.css?v=1.4.20">
  <link rel="stylesheet" href="assets/css/dark-luxury.css?v=1.0.18">
  <?php if ($currentPage === 'home'): ?><script>try{if(sessionStorage.getItem('uscinemasIntroSeen')!=='1'){document.documentElement.classList.add('cinema-intro-pending')}}catch(e){}</script><?php endif; ?>
</head>
<body data-page="<?= htmlspecialchars($currentPage ?: 'status', ENT_QUOTES, 'UTF-8') ?>">
<?php if ($currentPage === 'home'): ?>
<div class="cinema-loader" data-cinema-loader aria-hidden="true">
  <div class="cinema-loader__content">
    <div class="cinema-loader__logo"><img src="assets/images/us-cinemas-logo.png" alt=""><span></span></div>
    <p>Settle in. Something special begins.</p>
    <div class="cinema-loader__progress"><span></span></div>
  </div>
</div>
<?php endif; ?>
<div class="page-transition" aria-hidden="true"></div>
<a class="skip-link" href="#main-content">Skip to content</a>
<header class="site-header" id="site-header">
  <div class="site-header__inner container">
    <a class="brand" href="index.php" aria-label="US Cinemas home"><img src="assets/images/us-cinemas-logo.png" alt="US Cinemas"></a>
    <button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false" aria-controls="primary-nav"><span></span><span></span></button>
    <nav class="primary-nav" id="primary-nav" aria-label="Main navigation">
      <?php foreach ($navigation as $item): ?>
        <a href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>"<?= $currentPage === $item['key'] ? ' class="is-active" aria-current="page"' : '' ?>><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></a>
      <?php endforeach; ?>
      <a class="nav-book" href="index.php#locations">Book tickets <span aria-hidden="true">↗</span></a>
    </nav>
  </div>
</header>
<div id="main-content"></div>
