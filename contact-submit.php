<?php
require_once __DIR__ . '/site-config.php';
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
function redirect_status(string $status): void {
    header('Location: thank-you.php?status=' . rawurlencode($status), true, 303);
    exit;
}
function clean_line(string $value, int $max = 240): string {
    $value = trim((string)preg_replace('/[\r\n\t]+/', ' ', $value));
    return function_exists('mb_substr') ? mb_substr($value, 0, $max, 'UTF-8') : substr($value, 0, $max);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact-us.php', true, 303);
    exit;
}
$sessionToken = $_SESSION['uscinemas_form_token'] ?? '';
$formToken = $_POST['csrf_token'] ?? '';
if (!$sessionToken || !is_string($formToken) || !hash_equals($sessionToken, $formToken)) {
    redirect_status('invalid');
}
if (!empty($_POST['website'])) {
    redirect_status('sent');
}
$name = clean_line((string)($_POST['name'] ?? ''), 100);
$email = trim((string)($_POST['email'] ?? ''));
$phone = clean_line((string)($_POST['phone'] ?? ''), 30);
$message = trim((string)($_POST['message'] ?? ''));
$type = clean_line((string)($_POST['enquiry_type'] ?? 'General enquiry'), 80);
if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 180 || strlen($message) > 3000 || strlen($phone) > 30) {
    redirect_status('invalid');
}
$allowedTypes = ['General enquiry', 'Contact enquiry', 'Franchise enquiry', 'Bulk booking enquiry', 'Developer partnership enquiry'];
if (!in_array($type, $allowedTypes, true)) { redirect_status('invalid'); }
$extra = [];
if ($type === 'Franchise enquiry') {
    $extra['City'] = clean_line((string)($_POST['city'] ?? ''), 100);
    if ($extra['City'] === '' || $message === '') { redirect_status('invalid'); }
}
if ($type === 'Bulk booking enquiry') {
    $locationNames = array_column($site['locations'], 'name');
    $location = clean_line((string)($_POST['location'] ?? ''), 180);
    $band = clean_line((string)($_POST['attendee_band'] ?? ''), 30);
    $validBands = ['100 - 150', '150 - 200', '200+', 'Others'];
    if (!in_array($location, $locationNames, true) || !in_array($band, $validBands, true) || $message === '') { redirect_status('invalid'); }
    $extra['Preferred location'] = $location;
    if ($band === 'Others') {
        $other = filter_var($_POST['attendee_other'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100000]]);
        if ($other === false) { redirect_status('invalid'); }
        $extra['Number of attendees'] = (string)$other;
    } else {
        $extra['Number of attendees'] = $band;
    }
}
if ($type === 'Developer partnership enquiry') {
    $required = [
        'Mall name' => ['mall_name', 160],
        'Location' => ['location', 160],
        'Catchment' => ['catchment', 240],
    ];
    foreach ($required as $label => $descriptor) {
        $field = $descriptor[0];
        $limit = $descriptor[1];
        $value = clean_line((string)($_POST[$field] ?? ''), $limit);
        if ($value === '') { redirect_status('invalid'); }
        $extra[$label] = $value;
    }
    foreach (['Mall / area (sq. ft.)' => 'mall_size', 'No. of screens preferred' => 'screens_preferred'] as $label => $field) {
        $value = filter_var($_POST[$field] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100000000]]);
        if ($value === false) { redirect_status('invalid'); }
        $extra[$label] = number_format((int)$value);
    }
    $lease = clean_line((string)($_POST['lease_model'] ?? ''), 60);
    if (!in_array($lease, ['Revenue Sharing', 'Minimum Guarantee'], true)) { redirect_status('invalid'); }
    $extra['Lease model'] = $lease;
}
$type = preg_replace('/[^a-zA-Z0-9 &-]/', '', $type) ?: 'General enquiry';
$recipients = array_values(array_unique(array_filter(
    $site['form_recipients'] ?? [$site['form_recipient'] ?? ''],
    static fn($address) => is_string($address) && filter_var($address, FILTER_VALIDATE_EMAIL)
)));
$sender = filter_var($site['email'], FILTER_VALIDATE_EMAIL);
if (!$recipients || !$sender) { redirect_status('error'); }
$body = "New website enquiry\n\nType: {$type}\nName: {$name}\nEmail: {$email}\nPhone: {$phone}\n";
foreach ($extra as $label => $value) { $body .= $label . ': ' . $value . "\n"; }
if ($message !== '') { $body .= "\nMessage:\n{$message}\n"; }
$subject = 'US Cinemas website: ' . $type;
$headers = [
    'From: US Cinemas Website <' . $sender . '>',
    'Reply-To: ' . $email,
    'Content-Type: text/plain; charset=UTF-8',
    'X-Mailer: PHP/' . PHP_VERSION,
];
$sent = mail(implode(', ', $recipients), $subject, wordwrap($body, 70), implode("\r\n", $headers));
redirect_status($sent ? 'sent' : 'error');
