<?php
require_once __DIR__ . '/site-config.php';
$currentPage = 'contact';
$pageTitle = 'Contact Us | US Cinemas';
$pageDescription = 'Contact US Cinemas about venue information, customer support, deals, accessibility or general enquiries.';
$pageHeroEyebrow = 'We’d be glad to hear from you';
$pageHeroTitle = 'Let’s make your <em>visit easy.</em>';
$pageHeroText = 'Questions about a venue, group visit or the US Cinemas experience? Get in touch.';
$pageHeroImage = 'assets/images/lobby.jpg';
$formType = 'General enquiry';
include __DIR__ . '/includes/header.php';
?>
<main class="inner-page">
  <?php include __DIR__ . '/includes/page-hero.php'; ?>
  <section class="section-pad contact-page"><div class="container contact-page__grid"><div><span class="eyebrow"><span class="eyebrow__line"></span> Contact US Cinemas</span><h2>Here to help<br><em>with the details.</em></h2><p>For booking changes or ticket support, please use the help options on District. For venue, bulk booking or general enquiries, contact our team here.</p><div class="contact-details"><a href="tel:<?= htmlspecialchars($site['phone_link'], ENT_QUOTES, 'UTF-8') ?>"><span>Call us</span><?= htmlspecialchars($site['phone_display'], ENT_QUOTES, 'UTF-8') ?></a><a href="mailto:<?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?>"><span>Email us</span><?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?></a></div></div><div class="form-panel"><h2>Send us a message</h2><p>Fields marked * are required.</p><?php include __DIR__ . '/includes/enquiry-form.php'; ?></div></div></section>
  <section class="locations section-pad contact-locations"><div class="container"><div class="section-heading section-heading--split"><div><span class="eyebrow"><span class="eyebrow__line"></span> Find us</span><h2>Choose a<br><em>location.</em></h2></div><p>Open directions or check current film listings at the venue on District.</p></div><?php include __DIR__ . '/includes/location-cards.php'; ?></div></section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
