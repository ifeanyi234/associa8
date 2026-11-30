<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

$redirect = static function (string $status, string $message = ''): void {
    header('Location: contact.php?status=' . $status . ($message !== '' ? '&msg=' . urlencode($message) : '') . '#enquiry');
    exit;
};

$token = (string) ($_POST['csrf_token'] ?? '');
if (empty($_SESSION['contact_csrf']) || !hash_equals((string) $_SESSION['contact_csrf'], $token)) {
    $redirect('error', 'Your session expired. Please send the form again.');
}

// Honeypot: real visitors never fill this hidden field.
if (trim((string) ($_POST['website'] ?? '')) !== '') {
    $redirect('sent');
}

// At most 3 enquiries per browser session every 10 minutes.
$now = time();
$recent = array_values(array_filter((array) ($_SESSION['contact_sent_at'] ?? []), static fn ($t) => is_int($t) && $t > $now - 600));
if (count($recent) >= 3) {
    $redirect('error', 'You have sent several messages recently. Please try again in a few minutes.');
}

$field = static fn (string $key, int $max): string => mb_substr(trim((string) ($_POST[$key] ?? '')), 0, $max);
$fullName = $field('fullName', 120);
$orgName = $field('orgName', 150);
$orgType = $field('orgType', 60);
$phone = $field('phone', 40);
$email = $field('email', 150);
$location = $field('location', 120);
$message = $field('message', 5000);

$orgTypes = require __DIR__ . '/inc/org-types.php';
if ($fullName === '' || $orgName === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !isset($orgTypes[$orgType])) {
    $redirect('error', 'Please complete every required field with valid details.');
}

require_once __DIR__ . '/inc/env.php';
if (!is_file(__DIR__ . '/vendor/autoload.php') || associa8_env('ASSOCIA8_MAIL_HOST') === '') {
    error_log('Contact enquiry could not be delivered: set ASSOCIA8_MAIL_HOST and the other ASSOCIA8_MAIL_* values in .env (and run composer install).');
    $redirect('error', 'Our contact inbox is not available right now. Please try again later.');
}
require_once __DIR__ . '/inc/mailer.php';

$recipient = associa8_env('ASSOCIA8_CONTACT_EMAIL') ?: (defined('MAIL_FROM_EMAIL') ? MAIL_FROM_EMAIL : '');
if ($recipient === '' || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
    error_log('Contact enquiry could not be delivered: no ASSOCIA8_CONTACT_EMAIL or MAIL_FROM configured.');
    $redirect('error', 'Our contact inbox is not available right now. Please try again later.');
}

$e = static fn (string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
$rows = [
    'Name' => $fullName,
    'Organisation' => $orgName,
    'Type' => $orgTypes[$orgType][0],
    'Email' => $email,
    'Phone' => $phone !== '' ? $phone : '—',
    'Location' => $location !== '' ? $location : '—',
];
$table = '';
foreach ($rows as $label => $value) {
    $table .= '<tr><td style="padding:6px 12px 6px 0;color:#7b8496">' . $e($label) . '</td><td style="padding:6px 0"><strong>' . $e($value) . '</strong></td></tr>';
}
$body = '<h2 style="margin:0 0 12px">New enquiry from the website</h2>'
    . '<table role="presentation" style="border-collapse:collapse;margin-bottom:16px">' . $table . '</table>'
    . '<p style="white-space:pre-wrap;margin:0">' . $e($message) . '</p>';

if (!send_app_mail($recipient, 'Associa8', 'Website enquiry: ' . $orgName, $body, 'Enquiry from ' . $fullName)) {
    $redirect('error', 'We could not send your message right now. Please try again shortly.');
}

$recent[] = $now;
$_SESSION['contact_sent_at'] = $recent;
unset($_SESSION['contact_csrf']);
$redirect('sent');
