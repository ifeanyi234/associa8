<?php
require_once 'inc/auth.php';
require_once '../inc/db.php';
require_once '../inc/paystack.php';
require_once '../inc/subscription.php';

function billing_callback_redirect(string $type, string $text): void
{
    $_SESSION['billing_notice'] = ['type' => $type, 'text' => $text];
    header('Location: billing.php');
    exit;
}

$orgId = (int) ($_SESSION['org_id'] ?? 0);
$reference = trim((string) ($_GET['reference'] ?? ''));
if ($orgId < 1 || $reference === '' || strlen($reference) > 100 || !preg_match('/^[A-Za-z0-9_-]+$/', $reference)) {
    billing_callback_redirect('error', 'The payment could not be confirmed.');
}

// The pending row ties the reference to this organisation, plan and amount.
$pending = db_fetch_one(
    $conn,
    'SELECT org_id, plan, amount_kobo, status, initiated_by FROM subscription_payments WHERE reference = ? AND org_id = ? LIMIT 1',
    [$reference, $orgId]
);
if (!$pending) {
    billing_callback_redirect('error', 'That payment reference does not belong to your organisation.');
}
if ($pending['status'] === 'success') {
    billing_callback_redirect('success', 'This payment was already confirmed. Reference: ' . $reference);
}

$verification = associa8_paystack_verify_reference($reference);
$metadata = is_array($verification['metadata'] ?? null) ? $verification['metadata'] : [];
if (
    !$verification
    || ($verification['status'] ?? '') !== 'success'
    || !hash_equals($reference, (string) ($verification['reference'] ?? ''))
    || ($verification['currency'] ?? '') !== 'NGN'
) {
    if ($verification && in_array($verification['status'] ?? '', ['failed', 'abandoned', 'reversed'], true)) {
        db_query($conn, "UPDATE subscription_payments SET status = 'failed' WHERE reference = ? AND status = 'pending'", [$reference]);
    }
    billing_callback_redirect('error', 'The payment was not completed. If you were debited, contact Associa8 with reference ' . $reference . '.');
}

if (
    ($metadata['purpose'] ?? '') !== 'subscription'
    || (int) ($metadata['org_id'] ?? 0) !== $orgId
    || (string) ($metadata['plan'] ?? '') !== (string) $pending['plan']
    || (int) ($verification['amount'] ?? 0) !== (int) $pending['amount_kobo']
) {
    error_log('Subscription payment mismatch for reference ' . $reference);
    billing_callback_redirect('error', 'The payment details did not match your order. Contact Associa8 with reference ' . $reference . '.');
}

$customerCode = (string) ($verification['customer']['customer_code'] ?? '');
$result = subscription_apply_payment(
    $conn,
    $orgId,
    (string) $pending['plan'],
    $reference,
    (int) $pending['amount_kobo'],
    $customerCode !== '' ? $customerCode : null,
    $pending['initiated_by'] !== null ? (int) $pending['initiated_by'] : null
);

if ($result === 'error') {
    billing_callback_redirect('error', 'Your payment succeeded but could not be recorded yet. It will be applied automatically; quote reference ' . $reference . ' if it does not appear.');
}

$state = subscription_state(subscription_get($conn, $orgId));
billing_callback_redirect(
    'success',
    'Payment received. Your ' . (subscription_plan((string) $pending['plan'])['name'] ?? 'plan') . ' plan is active until ' . subscription_display_date($state['access_until']) . '.'
);
