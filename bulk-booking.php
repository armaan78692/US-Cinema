<?php
require_once __DIR__ . '/site-config.php';
$currentPage = 'bulk';
$pageTitle = 'Bulk Booking | US Cinemas';
$pageDescription = 'Plan a group, school, corporate or celebration outing at US Cinemas. Send a bulk booking enquiry.';
$pageHeroEyebrow = 'Bring everyone together';
$pageHeroTitle = 'Big screen. <em>Big group.</em>';
$pageHeroText = 'Planning a group outing, corporate event or private celebration? Let’s talk.';
$pageHeroImage = 'assets/images/hero-auditorium.jpg';
$formType = 'Bulk booking enquiry';
$formExtras = [
  ['name' => 'location', 'label' => 'Preferred US Cinemas location', 'type' => 'select', 'required' => true, 'options' => array_column($site['locations'], 'name')],
  ['name' => 'attendee_band', 'label' => 'Number of attendees', 'type' => 'select', 'required' => true, 'options' => ['100 - 150', '150 - 200', '200+', 'Others'], 'data_other_toggle' => 'attendee_other'],
  ['name' => 'attendee_other', 'label' => 'Enter number of attendees', 'type' => 'number', 'required' => true, 'min' => 1, 'step' => 1, 'placeholder' => 'Enter the number', 'hidden' => true],
];
$textareaPlaceholder = 'Preferred Movie, Date, Showtime, F&B Requirements';
include __DIR__ . '/includes/header.php';
?>
<main class="inner-page">
  <?php include __DIR__ . '/includes/page-hero.php'; ?>
  <section class="section-pad bulk-page"><div class="container"><div class="section-heading section-heading--split"><div><span class="eyebrow"><span class="eyebrow__line"></span> Make it a shared experience</span><h2>For teams,<br><em>friends and families.</em></h2></div><p>Tell us your preferred venue, group size and date. Our team will respond with availability and booking details.</p></div>
    <?php
      $bulkEnquiryTypes = [
        ['title' => 'Corporate outings', 'copy' => 'Plan a relaxed team evening or client get-together.'],
        ['title' => 'School & community groups', 'copy' => 'Coordinate a group visit with the cinema team.'],
        ['title' => 'Celebrations', 'copy' => 'Bring your people together for a special occasion.'],
      ];
      $whatsappNumber = preg_replace('/\D+/', '', $site['phone_link']);
    ?>
    <div class="bulk-types">
      <?php foreach ($bulkEnquiryTypes as $index => $enquiryType):
        $message = 'Hello US Cinemas, I am interested in a bulk booking for ' . $enquiryType['title'] . '. Preferred venue: ____. Group size: ____. Preferred date: ____. Please share availability and booking details.';
        $whatsappUrl = 'https://wa.me/' . $whatsappNumber . '?text=' . rawurlencode($message);
      ?>
        <a class="bulk-type-card" href="<?= htmlspecialchars($whatsappUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" aria-label="Enquire on WhatsApp about <?= htmlspecialchars($enquiryType['title'], ENT_QUOTES, 'UTF-8') ?>">
          <span class="bulk-type-card__number"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <h3><?= htmlspecialchars($enquiryType['title'], ENT_QUOTES, 'UTF-8') ?></h3>
          <p><?= htmlspecialchars($enquiryType['copy'], ENT_QUOTES, 'UTF-8') ?></p>
          <span class="bulk-type-card__action">Enquire on WhatsApp <span aria-hidden="true">↗</span></span>
        </a>
      <?php endforeach; ?>
    </div>
    <p class="bulk-email-option">Prefer email? <a href="mailto:<?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?>?subject=Bulk%20booking%20enquiry">Write to <?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?></a></p>
    <div class="form-panel form-panel--wide"><h2>Bulk booking enquiry</h2><p>Share the details and we’ll get back to you.</p><?php include __DIR__ . '/includes/enquiry-form.php'; ?></div></div></section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
