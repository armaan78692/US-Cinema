<?php
require_once __DIR__ . '/site-config.php';
$currentPage = 'about';
$pageTitle = 'About Us | US Cinemas';
$pageDescription = 'Discover the US Cinemas journey since 2016: four multiplexes, 20 screens and more than 1.4 million annual visitors across Delhi NCR.';
$pageHeroEyebrow = 'A considered cinema experience';
$pageHeroTitle = 'A place to <em>feel</em> the film.';
$pageHeroText = 'Comfort, atmosphere and the big screen come together for a better night out.';
$pageHeroImage = 'assets/images/eminence-cut.jpg';
include __DIR__ . '/includes/header.php';
?>
<main class="inner-page">
  <?php include __DIR__ . '/includes/page-hero.php'; ?>
  <section class="about-intro section-pad"><div class="container about-intro__grid"><span class="eyebrow"><span class="eyebrow__line"></span> About US Cinemas</span><div class="about-intro__copy"><h2>A Journey of Excellence <em>Since 2016.</em></h2><p>Established in 2016, US Cinemas has grown into a network of 4 multiplexes, featuring 20 state-of-the-art screens and welcoming over 1.4 million visitors annually.</p><p>Driven by a passion for exceptional entertainment, we bring together cutting-edge digital projection, immersive Dolby sound, premium comfort and contemporary auditoriums to deliver an elevated cinematic experience.</p><p>From our humble beginnings to becoming a growing cinema network, our commitment remains the same: making every movie an extraordinary experience.</p><p class="about-intro__signature"><strong>US Cinemas — Beyond the Screen. Into the Experience.</strong></p></div></div></section>
  <section class="about-stats section-pad" aria-label="US Cinemas at a glance">
    <div class="container">
      <div class="about-stats__heading"><span class="eyebrow"><span class="eyebrow__line"></span> US Cinemas — A decade of premium cinema experience</span></div>
      <div class="about-stats__grid">
        <article class="about-stat"><strong data-counter="10" data-suffix="+">10+</strong><span>Years in<br>operation</span></article>
        <article class="about-stat"><strong data-counter="4">4</strong><span>Operational<br>cinemas</span></article>
        <article class="about-stat"><strong data-counter="20">20</strong><span>Screens<br>Delhi NCR</span></article>
        <article class="about-stat"><strong data-counter="1.4" data-decimals="1" data-suffix="M+">1.4M+</strong><span>Annual<br>visitors</span></article>
      </div>
    </div>
  </section>
  <section class="branch-showcases section-pad" id="our-locations">
    <div class="container">
      <div class="section-heading section-heading--split"><div><span class="eyebrow"><span class="eyebrow__line"></span> Find your US Cinemas</span><h2>Four locations.<br><em>One memorable evening.</em></h2></div><p>Explore your nearest venue, view directions and choose where to book your next cinema visit.</p></div>
      <?php
        $branchImages = ['gallery-1.jpg', 'aditya_mall3.jpg', 'galaxy_sphire.jpg', 'MOVIE_WORLD_PIC5.jpeg'];
        foreach ($site['locations'] as $i => $location):
          $image = $branchImages[$i] ?? 'hero-auditorium.jpg';
      ?>
        <article class="branch-feature<?= $i % 2 ? ' branch-feature--reverse' : '' ?>">
          <div class="branch-feature__image"><img src="assets/images/<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>" alt="US Cinemas experience at <?= htmlspecialchars($location['name'], ENT_QUOTES, 'UTF-8') ?>" loading="lazy"></div>
          <div class="branch-feature__details"><span class="eyebrow"><span class="eyebrow__line"></span> <?= htmlspecialchars($location['format'], ENT_QUOTES, 'UTF-8') ?></span><h3><?= htmlspecialchars($location['name'], ENT_QUOTES, 'UTF-8') ?></h3><p><?= htmlspecialchars($location['address'], ENT_QUOTES, 'UTF-8') ?></p><div class="branch-feature__actions"><a class="button button--gold" href="<?= htmlspecialchars($location['book'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Book on District <span aria-hidden="true">↗</span></a><a class="button button--outline" href="<?= htmlspecialchars($location['bookmyshow'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Book on BookMyShow <span aria-hidden="true">↗</span></a></div><a class="text-link text-link--small" href="<?= htmlspecialchars($location['map'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Get directions <span aria-hidden="true">↗</span></a></div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
  <section class="about-auditoriums section-pad" id="auditoriums"><div class="container"><div class="section-heading section-heading--split"><div><span class="eyebrow"><span class="eyebrow__line"></span> Two auditorium experiences</span><h2>Choose how<br><em>you settle in.</em></h2></div><p>Explore the US Cinemas auditorium formats, then select a location to see live availability on District or BookMyShow.</p></div><div class="screen-grid"><article class="screen-card screen-card--large"><img src="assets/images/eminence-cut.jpg" alt="Eminence Cut full recliner auditorium" loading="lazy"><div class="screen-card__overlay"></div><div class="screen-card__content"><span class="card-index">FULL RECLINER AUDITORIUM</span><h3>Eminence Cut</h3><p>Recline, relax and give the story your full attention.</p></div></article><article class="screen-card"><img src="assets/images/europa.jpg" alt="Europa rocker seat auditorium" loading="lazy"><div class="screen-card__overlay"></div><div class="screen-card__content"><span class="card-index">ROCKER SEAT AUDITORIUM</span><h3>Europa</h3><p>A comfortable, easygoing way to enjoy the big screen.</p></div></article></div></div></section>
  <section class="about-hospitality section-pad" id="hospitality"><div class="container details__grid"><div class="details__visual"><img src="assets/images/aditya_mall4.jpg" alt="US Cinemas cafeteria" loading="lazy"></div><div class="details__copy"><span class="eyebrow"><span class="eyebrow__line"></span> Made for your visit</span><h2>Thoughtful details.<br><em>Better moments.</em></h2><div class="amenities"><div class="amenity"><span class="amenity__number">01</span><div><h3>Comfort-led seating</h3><p>Recliner and rocker seat options across our auditorium formats.</p></div></div><div class="amenity"><span class="amenity__number">02</span><div><h3>Big-screen picture</h3><p>A spacious screen and clear projection for an immersive view.</p></div></div><div class="amenity"><span class="amenity__number">03</span><div><h3>Freshly prepared refreshments</h3><p>Make room for something special—discover the café experience at US Cinemas.</p></div></div><div class="amenity"><span class="amenity__number">04</span><div><h3>Convenient parking</h3><p>Free parking is available for US cinema visitors at all location.</p></div></div></div><a class="button button--outline" href="gallery.php">View the gallery <span aria-hidden="true">↗</span></a></div></div></section>
  <section class="inner-cta"><div class="container inner-cta__row"><div><span class="eyebrow"><span class="eyebrow__line"></span> Ready when you are</span><h2>Choose your location<br>and book your seats.</h2></div><a class="button button--gold" href="index.php#locations">Book on District <span aria-hidden="true">↗</span></a></div></section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
