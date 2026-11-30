<?php
require_once 'inc/auth.php';
require_once '../inc/db.php';
require_once '../inc/paystack.php';
require_once '../inc/subscription.php';

function billing_checkout_fail(string $message): void
{
    $_SESSION['billing_notice'] = ['type' => 'error', 'text' => $message];
    header('Location: billing.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: billing.php');
    exit;
}

$token = (string) ($_POST['csrf_token'] ?? '');
if (empty($_SESSION['billing_csrf']) || !hash_equals((string) $_SESSION['billing_csrf'], $token)) {
    billing_checkout_fail('This form expired. Please try again.');
}

$orgId = (int) ($_SESSION['org_id'] ?? 0);
$accountId = (int) ($_SESSION['user_id'] ?? 0);
$planKey = (string) ($_POST['plan'] ?? '');
$plan = subscription_plan($planKey);
if ($orgId < 1 || !$plan) {
    billing_checkout_fail('Choose a valid plan.');
}
if (!associa8_paystack_enabled()) {
    billing_checkout_fail('Online payment is not configured. Contact Associa8 support.');
}

// Receipts go to the Super Admin's email, falling back to the organisation's email.
$contact = db_fetch_one(
    $conn,
    'SELECT ai.email AS admin_email, o.email AS org_email
     FROM `admin-info` ai INNER JOIN `org-info` o ON o.id = ai.org_id
     WHERE ai.acc_id = ? AND ai.org_id = ? LIMIT 1',
    [$accountId, $orgId]
);
$email = (string) ($contact['admin_email'] ?? '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $email = (string) ($contact['org_email'] ?? '');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    billing_checkout_fail('Add a valid email address to your administrator profile before paying.');
}

$amountKobo = (int) $plan['price'] * 100;
$reference = 'A8S-' . $orgId . '-' . strtoupper(bin2hex(random_bytes(8)));

if (!db_query(
    $conn,
    "INSERT INTO subscription_payments (org_id, plan, reference, amount_kobo, status, initiated_by) VALUES (?, ?, ?, ?, 'pending', ?)",
    [$orgId, $planKey, $reference, $amountKobo, $accountId]
)) {
    billing_checkout_fail('The payment could not be started. Please try again.');
}

$checkoutUrl = associa8_paystack_initialize_checkout(
    $amountKobo,
    $email,
    $reference,
    associa8_app_url() . '/admin/billing-callback.php',
    [
        'purpose' => 'subscription',
        'org_id' => $orgId,
        'plan' => $planKey,
        'account_id' => $accountId,
        'custom_fields' => [
            ['display_name' => 'Plan', 'variable_name' => 'plan', 'value' => $plan['name']],
        ],
    ],
    associa8_paystack_plan_code($planKey)
);

if ($checkoutUrl === null) {
    db_query($conn, "UPDATE subscription_payments SET status = 'failed' WHERE reference = ? AND status = 'pending'", [$reference]);
    billing_checkout_fail('Paystack could not start the payment. Please try again in a moment.');
}

header('Location: ' . $checkoutUrl);
exit;
