<?php
require_once __DIR__ . '/site-config.php';
$currentPage = '';
$pageTitle = 'Enquiry status | US Cinemas';
$pageDescription = 'US Cinemas enquiry response.';
$status = (string)($_GET['status'] ?? 'sent');
$messages = [
  'sent' => ['Thank you for<br><em>getting in touch.</em>', 'Your enquiry has been sent. The US Cinemas team will get back to you.'],
  'invalid' => ['Please check<br><em>your details.</em>', 'Some information was missing or invalid. Please return to the form and try again.'],
  'error' => ['We couldn’t send<br><em>your message.</em>', 'Please email or call US Cinemas directly and the team will be happy to help.'],
];
if (!isset($messages[$status])) { $status = 'sent'; }
include __DIR__ . '/includes/header.php';
?>
<main class="inner-page"><section id="top" class="status-page"><div class="container"><span class="eyebrow"><span class="eyebrow__line"></span> US Cinemas</span><h1><?= $messages[$status][0] ?></h1><p><?= htmlspecialchars($messages[$status][1], ENT_QUOTES, 'UTF-8') ?></p><div class="hero__actions"><a class="button button--gold" href="contact-us.php">Back to Contact Us <span aria-hidden="true">↗</span></a><a class="text-link text-link--light" href="index.php">Return home <span aria-hidden="true">↗</span></a></div></div></section></main>
<?php include __DIR__ . '/includes/footer.php'; ?>
