<?php
require_once __DIR__ . '/site-config.php';
$currentPage = 'franchise';
$pageTitle = 'Franchise Enquiries | US Cinemas';
$pageDescription = 'Explore the US Cinemas FOCO franchise model and discuss a cinema opportunity with our team.';
$pageHeroEyebrow = 'Business enquiries';
$pageHeroTitle = 'Let’s build a <em>bigger screen.</em>';
$pageHeroText = 'Interested in a US Cinemas franchise or partnership? Tell us a little about your plans.';
$pageHeroImage = 'assets/images/lobby.jpg';
$formType = 'Franchise enquiry';
$formExtras = [
  ['name' => 'city', 'label' => 'City', 'required' => true, 'maxlength' => 100],
];
$textareaPlaceholder = 'Prior Expertise in Hospitality Industry, Investment, Preferred City, Location';
include __DIR__ . '/includes/header.php';
?>
<main class="inner-page">
  <?php include __DIR__ . '/includes/page-hero.php'; ?>

  <section class="section-pad form-page">
    <div class="container form-page__grid">
      <div class="form-page__copy">
        <span class="eyebrow"><span class="eyebrow__line"></span> Franchise with US Cinemas</span>
        <h2>Bring a memorable cinema experience to your <em>city.</em></h2>
        <p>Share your location, experience and plans with our team. We’ll get in touch to discuss the next steps and the information needed for a franchise conversation.</p>

        <aside class="franchise-model">
          <span>Our operating approach</span>
          <h3>FOCO model</h3>
          <p><strong>Franchise Owned, Company Operated.</strong> The investment partner owns the franchise project, while US Cinemas operates the cinema. Roles, investment structure and commercial terms are discussed and agreed for each opportunity.</p>
        </aside>

        <div class="form-aside">
          <span>Prefer to speak?</span>
          <a href="tel:<?= htmlspecialchars($site['phone_link'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($site['phone_display'], ENT_QUOTES, 'UTF-8') ?></a>
          <a href="mailto:<?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?></a>
        </div>
      </div>

      <div class="form-panel">
        <h2>Franchise enquiry</h2>
        <p>Fields marked * are required.</p>
        <?php include __DIR__ . '/includes/enquiry-form.php'; ?>
      </div>
    </div>
  </section>

  <section class="section-pad franchise-offer">
    <div class="container">
      <div class="section-heading section-heading--split">
        <div>
          <span class="eyebrow"><span class="eyebrow__line"></span> The partnership</span>
          <h2>What we <em>offer.</em></h2>
        </div>
        <p>A decade of cinema expertise, elevated operations and a distinctive guest experience—brought together for a considered franchise partnership.</p>
      </div>

      <div class="franchise-offer__grid">
        <article class="franchise-offer__card">
          <span>01</span>
          <h3>A decade of cinema expertise</h3>
          <p>Ten years of industry experience, shaped into a thoughtful understanding of what makes a cinema destination stand apart.</p>
        </article>
        <article class="franchise-offer__card">
          <span>02</span>
          <h3>Expert-led operations</h3>
          <p>Company-led cinema operations focused on consistent standards, attentive service and a well-managed venue.</p>
        </article>
        <article class="franchise-offer__card">
          <span>03</span>
          <h3>Premium by design</h3>
          <p>From arrival to final frame, considered spaces and warm hospitality shape a more elevated guest experience.</p>
        </article>
        <article class="franchise-offer__card">
          <span>04</span>
          <h3>Strategic location insight</h3>
          <p>Assess the site, catchment and local opportunity together, with clarity at every planning stage.</p>
        </article>
        <article class="franchise-offer__card">
          <span>05</span>
          <h3>A distinctive brand presence</h3>
          <p>Bring the US Cinemas identity to your market through cohesive brand expression and considered launch planning.</p>
        </article>
        <article class="franchise-offer__card">
          <span>06</span>
          <h3>A partnership built around FOCO</h3>
          <p>Franchise ownership paired with company-led operations, with responsibilities and commercial terms aligned for each opportunity.</p>
        </article>
      </div>
    </div>
  </section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
