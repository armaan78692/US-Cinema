<?php
require_once __DIR__ . '/site-config.php';
$currentPage = 'developers';
$pageTitle = 'Developers | US Cinemas';
$pageDescription = 'Explore upcoming US Cinemas projects and enquire about mall and property partnerships.';
$pageHeroEyebrow = 'Property partnerships';
$pageHeroTitle = 'The next destination<br>for <em>cinema.</em>';
$pageHeroText = 'We partner with developers and mall owners to bring thoughtfully designed cinema experiences to new communities.';
$pageHeroImage = 'assets/images/MOVIE_WORLD_PIC3.jpeg';
$formType = 'Developer partnership enquiry';
$formExtras = [
  ['name' => 'mall_name', 'label' => 'Mall name', 'required' => true, 'maxlength' => 160],
  ['name' => 'location', 'label' => 'Location', 'required' => true, 'maxlength' => 160],
  ['name' => 'catchment', 'label' => 'Catchment', 'required' => true, 'maxlength' => 240],
  ['name' => 'mall_size', 'label' => 'Mall / area (sq. ft.)', 'type' => 'number', 'required' => true, 'min' => 1, 'step' => 1],
  ['name' => 'screens_preferred', 'label' => 'No. of screens preferred', 'type' => 'number', 'required' => true, 'min' => 1, 'step' => 1],
  ['name' => 'lease_model', 'label' => 'Lease model', 'type' => 'select', 'required' => true, 'options' => ['Revenue Sharing', 'Minimum Guarantee']],
];
$textareaRequired = false;
$showMessageField = false;
include __DIR__ . '/includes/header.php';
?>
<main class="inner-page">
  <?php include __DIR__ . '/includes/page-hero.php'; ?>
  <section class="section-pad upcoming-projects">
    <div class="container">
      <div class="section-heading section-heading--split"><div><span class="eyebrow"><span class="eyebrow__line"></span> Upcoming projects</span><h2>New places for<br><em>the big screen.</em></h2></div><p>We are exploring opportunities to bring the US Cinemas experience to new destinations. Project announcements will be shared here as they are confirmed.</p></div>
      <article class="upcoming-projects__card"><span class="upcoming-projects__index">NEXT CHAPTER</span><div><h3>Future destinations</h3><p>Have a mall or property that could be a great fit? Share its details with our development team.</p></div><a class="text-link" href="#developer-enquiry">Discuss a location <span aria-hidden="true">↗</span></a></article>
    </div>
  </section>
  <section class="section-pad form-page developer-enquiry" id="developer-enquiry"><div class="container form-page__grid"><div class="form-page__copy"><span class="eyebrow"><span class="eyebrow__line"></span> Work with US Cinemas</span><h2>Let’s create a destination worth <em>visiting.</em></h2><p>Tell us about your property, its catchment and the lease model you have in mind. Our team will review the opportunity and contact you.</p><div class="form-aside"><span>Prefer to speak?</span><a href="tel:<?= htmlspecialchars($site['phone_link'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($site['phone_display'], ENT_QUOTES, 'UTF-8') ?></a><a href="mailto:<?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?></a></div></div><div class="form-panel"><h2>Developer enquiry</h2><p>Fields marked * are required.</p><?php include __DIR__ . '/includes/enquiry-form.php'; ?></div></div></section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
