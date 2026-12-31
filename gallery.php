<?php
require_once __DIR__ . '/site-config.php';
$currentPage = 'gallery';
$pageTitle = 'Gallery | US Cinemas';
$pageDescription = 'Explore the auditoriums, lobby and cafeteria at US Cinemas.';
$pageHeroEyebrow = 'Step inside';
$pageHeroTitle = 'A closer look at the <em>experience.</em>';
$pageHeroText = 'Explore the spaces where your next cinema night begins.';
$pageHeroImage = 'assets/images/lobby.jpg';
$galleryItems = [
  ['aditya_mall3.jpg', 'Eminence-Cut', 'Seating'], ['europa.jpg', 'Europa seating', 'Seating'],
  ['gallery-3.jpg', 'Eminence-Cut seating', 'Seating'], ['aditya_mall4.jpg', 'The Royalty', 'Interiors'],
  ['gallery-4.jpg', 'Europa', 'Interiors'], ['MOVIE_WORLD_PIC3.jpeg', 'Concessions', 'Refreshments'],
  ['MOVIE_WORLD_PIC1.jpeg', 'Auditorium foyer', 'Interiors'],['galaxy-blue-sapphire.webp', 'Eminence-Cut', 'Seating'],
  ['gallery-6.jpg', 'Freshly prepared cafeteria counter', 'Refreshments'],
  ['gallery-7.jpg', 'Eminence-Cut entrance', 'Interiors'], ['gallery-8.jpg', 'Rest room', 'Restrooms'],
  ['galaxy-blue-sapphire.avif', 'Eminence-Cut seating', 'Seating'], ['hero-auditorium.jpg', 'Europa ', 'Seating'],
  ['galaxy_sapphire.jpg', 'Lobby and service area', 'Interiors'], ['MOVIE_WORLD_PIC5.jpeg', 'Auditorium view', 'Seating'],
  ['MOVIE_WORLD_PIC4.jpeg', 'Rest room', 'Restrooms'],
];
include __DIR__ . '/includes/header.php';
?>
<main class="inner-page">
  <?php include __DIR__ . '/includes/page-hero.php'; ?>
  <section class="section-pad gallery-page"><div class="container"><div class="gallery-page__grid">
    <?php foreach ($galleryItems as $i => $item): ?><button class="gallery-item<?= $i === 0 ? ' gallery-item--tall' : '' ?>" type="button" data-lightbox="assets/images/<?= htmlspecialchars($item[0], ENT_QUOTES, 'UTF-8') ?>" data-gallery-category="<?= htmlspecialchars($item[2], ENT_QUOTES, 'UTF-8') ?>" aria-label="View <?= htmlspecialchars($item[1], ENT_QUOTES, 'UTF-8') ?>"><img src="assets/images/<?= htmlspecialchars($item[0], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($item[1], ENT_QUOTES, 'UTF-8') ?>" loading="lazy"><span>0<?= $i + 1 ?> <b><?= htmlspecialchars($item[1], ENT_QUOTES, 'UTF-8') ?></b><i>↗</i></span></button><?php endforeach; ?>
  </div></div></section>
  <section class="inner-cta"><div class="container inner-cta__row"><div><span class="eyebrow"><span class="eyebrow__line"></span> Make it your evening</span><h2>Find your US Cinemas<br>and book your seats.</h2></div><a class="button button--gold" href="index.php#locations">Choose a location <span aria-hidden="true">↗</span></a></div></section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
