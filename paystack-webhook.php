<?php
/**
 * Paystack webhook endpoint for Associa8 subscription billing.
 * Dashboard → Settings → API Keys & Webhooks → Webhook URL: https://<your-domain>/associa8/paystack-webhook.php
 *
 * Every request must carry a valid x-paystack-signature (HMAC-SHA512 of the body with the secret key).
 * Handles:
 *   charge.success            first payment (metadata.purpose = subscription) and automatic renewals
 *   subscription.create       stores the Paystack subscription code for auto-renewing plans
 *   subscription.disable /    marks the subscription cancelled (access continues to the paid date)
 *   subscription.not_renew
 *   invoice.payment_failed    marks the subscription past due
 * Member dues and event payments are confirmed by their own callbacks and are ignored here.
 */
require_once __DIR__ . '/inc/env.php';
require_once __DIR__ . '/inc/paystack.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$rawBody = (string) file_get_contents('php://input');
$signature = (string) ($_SERVER['HTTP_X_PAYSTACK_SIGNATURE'] ?? '');
if ($rawBody === '' || strlen($rawBody) > 200000 || !associa8_paystack_valid_signature($rawBody, $signature)) {
    http_response_code(401);
    exit;
}

$event = json_decode($rawBody, true);
if (!is_array($event) || !isset($event['event'], $event['data']) || !is_array($event['data'])) {
    http_response_code(400);
    exit;
}

require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/subscription.php';

$type = (string) $event['event'];
$data = $event['data'];
$customerCode = (string) ($data['customer']['customer_code'] ?? '');
$subscriptionCode = (string) ($data['subscription_code'] ?? ($data['subscription']['subscription_code'] ?? ''));

/** Maps a Paystack plan code back to an Associa8 plan key via ASSOCIA8_PAYSTACK_PLAN_* settings. */
function webhook_plan_key_for_code(string $planCode): ?string
{
    if ($planCode === '') {
        return null;
    }
    foreach (array_keys(subscription_plans()) as $planKey) {
        if (hash_equals(associa8_paystack_plan_code($planKey), $planCode)) {
            return $planKey;
        }
    }
    return null;
}

switch ($type) {
    case 'charge.success':
        $reference = (string) ($data['reference'] ?? '');
        $amountKobo = (int) ($data['amount'] ?? 0);
        $metadata = is_array($data['metadata'] ?? null) ? $data['metadata'] : [];
        if (($data['status'] ?? '') !== 'success' || ($data['currency'] ?? '') !== 'NGN' || $reference === '') {
            break;
        }

        if (($metadata['purpose'] ?? '') === 'subscription') {
            // First payment started from the billing page: must match the pending order exactly.
            $orgId = (int) ($metadata['org_id'] ?? 0);
            $pending = db_fetch_one($conn, 'SELECT plan, amount_kobo, initiated_by FROM subscription_payments WHERE reference = ? AND org_id = ? LIMIT 1', [$reference, $orgId]);
            if (!$pending || (string) $pending['plan'] !== (string) ($metadata['plan'] ?? '') || (int) $pending['amount_kobo'] !== $amountKobo) {
                error_log('Webhook: subscription charge did not match a pending order (' . $reference . ').');
                break;
            }
            subscription_apply_payment($conn, $orgId, (string) $pending['plan'], $reference, $amountKobo, $customerCode ?: null, $pending['initiated_by'] !== null ? (int) $pending['initiated_by'] : null);
            break;
        }

        // Automatic renewal on a Paystack Plan: identify the organisation by its Paystack customer.
        $planKey = webhook_plan_key_for_code((string) ($data['plan']['plan_code'] ?? ''));
        if ($planKey === null || $customerCode === '') {
            break; // Not an Associa8 subscription charge (e.g. member dues).
        }
        $subscription = db_fetch_one($conn, 'SELECT org_id FROM org_subscriptions WHERE paystack_customer_code = ? LIMIT 1', [$customerCode]);
        $plan = subscription_plan($planKey);
        if (!$subscription || !$plan || $amountKobo !== (int) $plan['price'] * 100) {
            error_log('Webhook: renewal could not be matched to an organisation or amount (' . $reference . ').');
            break;
        }
        subscription_apply_payment($conn, (int) $subscription['org_id'], $planKey, $reference, $amountKobo, $customerCode);
        break;

    case 'subscription.create':
        if ($customerCode !== '' && $subscriptionCode !== '') {
            db_query(
                $conn,
                'UPDATE org_subscriptions SET paystack_subscription_code = ?, paystack_email_token = ? WHERE paystack_customer_code = ?',
                [$subscriptionCode, (string) ($data['email_token'] ?? ''), $customerCode]
            );
        }
        break;

    case 'subscription.disable':
    case 'subscription.not_renew':
        if ($subscriptionCode !== '') {
            db_query($conn, "UPDATE org_subscriptions SET status = 'cancelled' WHERE paystack_subscription_code = ?", [$subscriptionCode]);
        }
        break;

    case 'invoice.payment_failed':
        if ($subscriptionCode !== '') {
            db_query($conn, "UPDATE org_subscriptions SET status = 'past_due' WHERE paystack_subscription_code = ?", [$subscriptionCode]);
        }
        break;
}

http_response_code(200);
echo 'ok';
