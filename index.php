<?php
require_once __DIR__ . '/site-config.php';
$currentPage = 'home';
$pageTitle = 'US Cinemas | A More Considered Cinema Experience';
$pageDescription = 'Discover the US Cinemas experience in Indirapuram: thoughtfully designed auditoriums, comfortable seating, freshly prepared refreshments and easy booking through District.';
include __DIR__ . '/includes/header.php';
?>
<main>
  <section class="hero hero--carousel" id="top" aria-label="US Cinemas highlights" data-carousel>
    <div class="hero-slide is-active" data-slide aria-hidden="false"><img class="hero-slide__image" src="assets/images/hero-auditorium.jpg" alt="" aria-hidden="true" fetchpriority="high" decoding="async">
      <div class="hero__shade"></div><div class="container hero__content">
        <p class="eyebrow"><span class="eyebrow__line"></span> A cinema experience by US Cinemas</p>
        <h1>The art of<br><em>movie night.</em></h1>
        <p class="hero__copy">Settle into your seat. Let the room fall quiet.<br class="desktop-only"> The story is about to begin.</p>
        <div class="hero__actions"><a class="button button--gold" href="#locations">Book tickets <span aria-hidden="true">↗</span></a><a class="text-link text-link--light" href="about-us.php">Discover US Cinemas <span aria-hidden="true">↗</span></a></div>
      </div>
    </div>
    <div class="hero-slide" data-slide aria-hidden="true"><img class="hero-slide__image" src="assets/images/MOVIE_WORLD_PIC5.jpeg" alt="" aria-hidden="true" loading="lazy" decoding="async">
      <div class="hero__shade"></div><div class="container hero__content">
        <p class="eyebrow"><span class="eyebrow__line"></span> Comfort takes centre stage</p>
        <h1>Lean back.<br><em>Look closer.</em></h1>
        <p class="hero__copy">Find your favourite seat and let the big screen take over.</p>
        <div class="hero__actions"><a class="button button--gold" href="about-us.php#auditoriums">Explore auditoriums <span aria-hidden="true">↗</span></a><a class="text-link text-link--light" href="#locations">Choose a location <span aria-hidden="true">↓</span></a></div>
      </div>
    </div>
    <div class="hero-slide" data-slide aria-hidden="true"><img class="hero-slide__image" src="assets/images/aditya_mall4.jpg" alt="" aria-hidden="true" loading="lazy" decoding="async">
      <div class="hero__shade"></div><div class="container hero__content">
        <p class="eyebrow"><span class="eyebrow__line"></span> The evening starts before the film</p>
        <h1>Stay for<br><em>the feeling.</em></h1>
        <p class="hero__copy">Take a moment in the lobby. Pick up something fresh.<br class="desktop-only"> Make the outing yours.</p>
        <div class="hero__actions"><a class="button button--gold" href="about-us.php#hospitality">Explore hospitality <span aria-hidden="true">↗</span></a><a class="text-link text-link--light" href="gallery.php">View the gallery <span aria-hidden="true">↗</span></a></div>
      </div>
    </div>
    <div class="hero__vertical">THE NIGHT STARTS HERE</div>
    <div class="carousel-controls container"><div class="carousel-dots" role="tablist" aria-label="Choose a featured slide"><button class="carousel-dot is-active" type="button" aria-label="Show slide 1" aria-selected="true"></button><button class="carousel-dot" type="button" aria-label="Show slide 2" aria-selected="false"></button><button class="carousel-dot" type="button" aria-label="Show slide 3" aria-selected="false"></button></div><div class="carousel-arrows"><button class="carousel-arrow" type="button" data-carousel-prev aria-label="Previous slide">←</button><span class="carousel-count"><b data-slide-current>01</b> / 03</span><button class="carousel-arrow" type="button" data-carousel-next aria-label="Next slide">→</button></div></div>
  </section>

  <section class="intro section-pad" id="experience">
    <div class="container intro__grid">
      <div class="intro__main">
        <span class="eyebrow"><span class="eyebrow__line"></span> The experience</span>
        <h2>More than<br><em>a movie.</em></h2>
        <p class="intro__lead">US Cinemas is built around the moments that make a cinema visit memorable: the anticipation before the film, the comfort of your seat, and the conversations after the credits.</p>
        <p class="intro__supporting">Choose your location and book directly through District to see current showtimes and ticket availability.</p>
        <a class="button button--dark" href="#locations">Choose a cinema <span aria-hidden="true">↗</span></a>
      </div>
      <div class="intro__image-wrap"><img src="assets/images/eminence-cut.jpg" alt="Comfortable red seats inside a US Cinemas auditorium" loading="lazy"><span class="image-caption">Settle in. The story is about to begin.</span></div>
    </div>
  </section>

  <section class="screens section-pad" id="auditoriums">
    <div class="container"><div class="section-heading section-heading--split"><div><span class="eyebrow"><span class="eyebrow__line"></span> Find your favourite seat</span><h2>Two ways to<br><em>feel the film.</em></h2></div><p>Choose the auditorium that suits your evening. Both are designed to keep you close to the story, with comfort at the centre of the experience.</p></div>
      <div class="screen-grid">
        <article class="screen-card screen-card--large"><img src="assets/images/eminence-cut.jpg" alt="Eminence Cut recliner auditorium" loading="lazy"><div class="screen-card__overlay"></div><div class="screen-card__content"><span class="card-index">01 — FULL RECLINER AUDITORIUM</span><h3>Eminence Cut</h3><p>Lean back, get comfortable and enjoy the film at your own pace.</p><a class="text-link text-link--light" href="about-us.php#auditoriums">Discover this auditorium <span aria-hidden="true">↗</span></a></div></article>
        <article class="screen-card"><img src="assets/images/MOVIE WORLD PIC2.jpeg" alt="Europa auditorium with rocker seating" loading="lazy"><div class="screen-card__overlay"></div><div class="screen-card__content"><span class="card-index">02 — ROCKER SEAT AUDITORIUM</span><h3>Europa</h3><p>A relaxed, welcoming seat for your next big-screen escape.</p><a class="text-link text-link--light" href="about-us.php#auditoriums">Discover this auditorium <span aria-hidden="true">↗</span></a></div></article>
      </div><div class="center-action"><a class="text-link" href="about-us.php">About the experience <span aria-hidden="true">↗</span></a></div>
    </div>
  </section>

  <section class="home-highlights section-pad" id="hospitality">
    <div class="container home-highlights__grid"><div><span class="eyebrow"><span class="eyebrow__line"></span> The details matter</span><h2>Come for the film.<br><em>Stay for the feeling.</em></h2><p>From the first hello in the lobby to the final frame, we want every part of your visit to feel easy, comfortable and worth looking forward to.</p><a class="button button--outline" href="about-us.php#hospitality">Explore the experience <span aria-hidden="true">↗</span></a></div><div class="home-highlights__media">
      <div class="cinema-video__topline"><span><i aria-hidden="true"></i> US CINEMAS / THE EXPERIENCE</span><span>STEP INSIDE&nbsp; ↗</span></div>
      <div class="cinema-video__frame">
        <iframe src="https://www.youtube.com/embed/AMTTIQasnWA?si=Unk8EfGK3Ey1P_RK&amp;rel=0" title="Step inside the US Cinemas experience" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen loading="lazy"></iframe>
      </div>
      <div class="cinema-video__foot"><span>THE US CINEMAS EXPERIENCE</span><span>PICTURE YOUR EVENING.</span></div>
    </div></div>
  </section>

  <section class="gallery-preview section-pad" aria-labelledby="gallery-preview-title"><div class="container"><div class="section-heading section-heading--split"><div><span class="eyebrow"><span class="eyebrow__line"></span> Step inside</span><h2 id="gallery-preview-title">See the space.<br><em>Picture your evening.</em></h2></div><p>Take a look around the auditoriums, lobby and cafeteria before you visit.</p></div><div class="space-carousel" data-space-carousel aria-label="US Cinemas photo carousel"><div class="space-carousel__stage" aria-live="polite"><figure class="space-carousel__slide" data-space-slide><img src="assets/images/gallery-1.jpg" alt="Rows of premium cinema seats" loading="lazy"><figcaption><span>01 / THE AUDITORIUM</span><b>Settle into the story.</b></figcaption></figure><figure class="space-carousel__slide" data-space-slide><img src="assets/images/galaxy-blue-sapphire.webp" alt="A warmly lit cinema entrance" loading="lazy"><figcaption><span>02 / THE ARRIVAL</span><b>Your evening begins here.</b></figcaption></figure><figure class="space-carousel__slide" data-space-slide><img src="assets/images/gallery-6.jpg" alt="US Cinemas refreshments counter" loading="lazy"><figcaption><span>03 / THE REFRESHMENTS</span><b>A little something before the film.</b></figcaption></figure><figure class="space-carousel__slide" data-space-slide><img src="assets/images/MOVIE_WORLD_PIC4.jpeg" alt="A closer view of the cinema auditorium" loading="lazy"><figcaption><span>04 / REST ROOM</span><b>Make yourself at home.</b></figcaption></figure><figure class="space-carousel__slide" data-space-slide><img src="assets/images/MOVIE_WORLD_PIC5.jpeg" alt="US Cinemas interior details" loading="lazy"><figcaption><span>05 / THE DETAILS</span><b>Made for a memorable visit.</b></figcaption></figure><figure class="space-carousel__slide" data-space-slide><img src="assets/images/MOVIE_WORLD_PIC3.jpeg" alt="US Cinemas refreshments counter" loading="lazy"><figcaption><span>06 / THE CONCESSIONS</span><b>A little something before the film.</b></figcaption></figure><figure class="space-carousel__slide" data-space-slide><img src="assets/images/aditya_mall4.jpg" alt="US Cinemas refreshments counter" loading="lazy"><figcaption><span>07 / THE CONCESSIONS</span><b>Feel the Legacy</b></figcaption></figure></div><div class="space-carousel__controls"><button class="carousel-arrow" type="button" data-space-prev aria-label="Previous photo">←</button><div class="space-carousel__pagination" data-space-dots aria-label="Choose a photo"></div><button class="carousel-arrow" type="button" data-space-next aria-label="Next photo">→</button></div></div><div class="center-action"><a class="text-link" href="gallery.php">View all photos <span aria-hidden="true">↗</span></a></div></div></section>

  <section class="testimonials section-pad" aria-labelledby="testimonials-title"><div class="container testimonials__layout"><div class="testimonials__intro"><span class="eyebrow"><span class="eyebrow__line"></span> A note from our guests</span><h2 id="testimonials-title">The best part<br>is <em>how it feels.</em></h2><p>Every visit should leave you looking forward to the next one.</p></div><div class="testimonial-slider" data-testimonial-slider aria-roledescription="carousel" aria-label="Guest testimonials"><div class="testimonial-slider__slides" aria-live="polite"><article class="testimonial-slide is-active" data-testimonial-slide><span class="testimonial-quote-mark" aria-hidden="true">“</span><blockquote>Comfortable recliners, a beautiful auditorium, and just the right atmosphere for a special night out.</blockquote><p class="testimonial-source">Shivani Malhotra<span>01 / 03</span></p></article><article class="testimonial-slide" data-testimonial-slide aria-hidden="true"><span class="testimonial-quote-mark" aria-hidden="true">“</span><blockquote>The lobby feels welcoming, and the whole visit is relaxed from the moment you arrive.</blockquote><p class="testimonial-source">Raj Prasad<span>02 / 03</span></p></article><article class="testimonial-slide" data-testimonial-slide aria-hidden="true"><span class="testimonial-quote-mark" aria-hidden="true">“</span><blockquote>A lovely place to catch a film with family, with comfortable seating and a warm, easygoing feel.</blockquote><p class="testimonial-source">Rahul Sharma<span>03 / 03</span></p></article></div><div class="testimonial-slider__controls"><div class="testimonial-slider__dots" data-testimonial-dots aria-label="Choose a testimonial"></div><div class="carousel-arrows"><button class="carousel-arrow" type="button" data-testimonial-prev aria-label="Previous testimonial">←</button><button class="carousel-arrow" type="button" data-testimonial-next aria-label="Next testimonial">→</button></div></div></div></div></section>

  <section class="locations section-pad" id="locations"><div class="container"><div class="section-heading section-heading--split"><div><span class="eyebrow"><span class="eyebrow__line"></span> Your evening, your location</span><h2>Find your<br><em>US Cinemas.</em></h2></div><p>Choose a venue to see current films and showtimes on District. Movie schedules and ticket availability are managed there.</p></div><?php include __DIR__ . '/includes/location-cards.php'; ?><p class="booking-note"><span aria-hidden="true">✦</span> District opens in a new tab for live movie listings, showtimes and ticket purchase.</p></div></section>

  <section class="last-call"><div class="last-call__image"></div><div class="last-call__shade"></div><div class="container last-call__content"><span class="eyebrow"><span class="eyebrow__line"></span> The lights are waiting</span><h2>Your next<br><em>great night out.</em></h2><a class="button button--gold" href="#locations">Choose a location <span aria-hidden="true">↗</span></a></div></section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
