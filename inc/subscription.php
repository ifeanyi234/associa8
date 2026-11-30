<?php
/**
 * Organisation subscriptions (Associa8 plans billed through Paystack).
 *
 * Rules
 * - An organisation has access while UTC now < max(trial_ends_at, current_period_end).
 * - A plan with trial_days > 0 starts "trialing"; others start "pending" until the first payment.
 * - Each successful payment adds one month, starting from the later of now or the current access end,
 *   so paying early never loses days.
 * - Payments are recorded once per Paystack reference (callback and webhook may both arrive).
 */

require_once __DIR__ . '/db-query.php';

const SUBSCRIPTION_PERIOD = '+1 month';

function subscription_plans(): array
{
    static $plans = null;
    if ($plans === null) {
        $plans = require __DIR__ . '/plans.php';
    }
    return $plans;
}

function subscription_plan(string $planKey): ?array
{
    $plans = subscription_plans();
    return $plans[$planKey] ?? null;
}

function subscription_price_label(int $naira): string
{
    return '₦' . number_format($naira);
}

function subscription_utc_now(): DateTimeImmutable
{
    return new DateTimeImmutable('now', new DateTimeZone('UTC'));
}

function subscription_parse(?string $value): ?DateTimeImmutable
{
    if ($value === null || $value === '') {
        return null;
    }
    try {
        return new DateTimeImmutable($value, new DateTimeZone('UTC'));
    } catch (Exception $exception) {
        return null;
    }
}

/** Creates the subscription row for a new organisation (call inside the signup transaction). */
function subscription_start(mysqli $conn, int $orgId, string $planKey): bool
{
    $plan = subscription_plan($planKey) ?? subscription_plan('basic');
    $planKey = subscription_plan($planKey) ? $planKey : 'basic';
    $trialDays = (int) ($plan['trial_days'] ?? 0);
    $status = $trialDays > 0 ? 'trialing' : 'pending';
    $trialEnds = $trialDays > 0 ? subscription_utc_now()->modify('+' . $trialDays . ' days')->format('Y-m-d H:i:s') : null;

    return (bool) db_query(
        $conn,
        'INSERT INTO org_subscriptions (org_id, plan, status, trial_ends_at) VALUES (?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE org_id = org_id',
        [$orgId, $planKey, $status, $trialEnds]
    );
}

/**
 * Loads the organisation's subscription. Organisations created before billing existed get a
 * 30-day window to subscribe (the same rule as the migration), so nobody is locked out abruptly.
 */
function subscription_get(mysqli $conn, int $orgId): ?array
{
    $row = db_fetch_one($conn, 'SELECT * FROM org_subscriptions WHERE org_id = ? LIMIT 1', [$orgId]);
    if ($row) {
        return $row;
    }
    $org = db_fetch_one($conn, 'SELECT pricing FROM `org-info` WHERE id = ? LIMIT 1', [$orgId]);
    if (!$org) {
        return null;
    }
    $planKey = subscription_plan((string) $org['pricing']) ? (string) $org['pricing'] : 'basic';
    db_query(
        $conn,
        "INSERT IGNORE INTO org_subscriptions (org_id, plan, status, trial_ends_at) VALUES (?, ?, 'trialing', ?)",
        [$orgId, $planKey, subscription_utc_now()->modify('+30 days')->format('Y-m-d H:i:s')]
    );
    return db_fetch_one($conn, 'SELECT * FROM org_subscriptions WHERE org_id = ? LIMIT 1', [$orgId]);
}

/** Summary used by the gate, the sidebar card and the billing page. */
function subscription_state(?array $subscription): array
{
    $now = subscription_utc_now();
    $trialEnds = subscription_parse($subscription['trial_ends_at'] ?? null);
    $paidUntil = subscription_parse($subscription['current_period_end'] ?? null);
    $accessUntil = $trialEnds;
    if ($paidUntil && (!$accessUntil || $paidUntil > $accessUntil)) {
        $accessUntil = $paidUntil;
    }

    $hasAccess = $subscription !== null && $accessUntil !== null && $now < $accessUntil;
    $inTrial = $hasAccess && $trialEnds !== null && $now < $trialEnds && (!$paidUntil || $paidUntil <= $now);
    $secondsLeft = $accessUntil ? $accessUntil->getTimestamp() - $now->getTimestamp() : 0;
    $daysLeft = $hasAccess ? (int) ceil($secondsLeft / 86400) : 0;
    $status = (string) ($subscription['status'] ?? 'pending');

    if (!$subscription) {
        $label = 'No subscription';
    } elseif ($inTrial) {
        $label = 'Free trial';
    } elseif ($hasAccess && $status === 'cancelled') {
        $label = 'Cancelled — active until period end';
    } elseif ($hasAccess) {
        $label = 'Active';
    } elseif ($status === 'pending' && !$paidUntil && !$trialEnds) {
        $label = 'Awaiting first payment';
    } else {
        $label = 'Expired';
    }

    return [
        'plan' => (string) ($subscription['plan'] ?? 'basic'),
        'status' => $status,
        'has_access' => $hasAccess,
        'in_trial' => $inTrial,
        'access_until' => $accessUntil,
        'days_left' => $daysLeft,
        'label' => $label,
        'auto_renew' => !empty($subscription['paystack_subscription_code']) && $status !== 'cancelled',
    ];
}

/**
 * Records a verified successful payment and extends access by one month.
 * Idempotent per reference. Returns 'applied', 'duplicate' or 'error'.
 */
function subscription_apply_payment(
    mysqli $conn,
    int $orgId,
    string $planKey,
    string $reference,
    int $amountKobo,
    ?string $customerCode = null,
    ?int $initiatedBy = null
): string {
    if (!subscription_plan($planKey) || $reference === '' || strlen($reference) > 100) {
        return 'error';
    }
    if (!mysqli_begin_transaction($conn)) {
        return 'error';
    }

    $existing = db_fetch_one($conn, 'SELECT id, status FROM subscription_payments WHERE reference = ? FOR UPDATE', [$reference]);
    if ($existing && $existing['status'] === 'success') {
        mysqli_commit($conn);
        return 'duplicate';
    }

    $subscription = db_fetch_one($conn, 'SELECT * FROM org_subscriptions WHERE org_id = ? FOR UPDATE', [$orgId]);
    if (!$subscription) {
        mysqli_rollback($conn);
        return 'error';
    }

    $now = subscription_utc_now();
    $state = subscription_state($subscription);
    $periodStart = ($state['access_until'] instanceof DateTimeImmutable && $state['access_until'] > $now)
        ? $state['access_until']
        : $now;
    $periodEnd = $periodStart->modify(SUBSCRIPTION_PERIOD);
    $fmt = 'Y-m-d H:i:s';

    $paymentSaved = $existing
        ? db_query(
            $conn,
            "UPDATE subscription_payments SET status = 'success', plan = ?, amount_kobo = ?, period_start = ?, period_end = ?, paid_at = ? WHERE id = ?",
            [$planKey, $amountKobo, $periodStart->format($fmt), $periodEnd->format($fmt), $now->format($fmt), (int) $existing['id']]
        )
        : db_query(
            $conn,
            "INSERT INTO subscription_payments (org_id, plan, reference, amount_kobo, status, initiated_by, period_start, period_end, paid_at)
             VALUES (?, ?, ?, ?, 'success', ?, ?, ?, ?)",
            [$orgId, $planKey, $reference, $amountKobo, $initiatedBy, $periodStart->format($fmt), $periodEnd->format($fmt), $now->format($fmt)]
        );

    $subscriptionSaved = db_query(
        $conn,
        "UPDATE org_subscriptions
         SET plan = ?, status = 'active', current_period_end = ?,
             paystack_customer_code = COALESCE(?, paystack_customer_code)
         WHERE org_id = ?",
        [$planKey, $periodEnd->format($fmt), $customerCode, $orgId]
    );
    // Keep the organisation's recorded plan in step with what it pays for.
    $orgSaved = db_query($conn, 'UPDATE `org-info` SET pricing = ? WHERE id = ?', [$planKey, $orgId]);

    if (!$paymentSaved || !$subscriptionSaved || !$orgSaved || !mysqli_commit($conn)) {
        mysqli_rollback($conn);
        error_log('Subscription payment could not be recorded for reference ' . $reference);
        return 'error';
    }
    return 'applied';
}

function subscription_payments(mysqli $conn, int $orgId, int $limit = 12): array
{
    return db_fetch_all(
        $conn,
        'SELECT reference, plan, amount_kobo, status, period_start, period_end, paid_at, created_at
         FROM subscription_payments WHERE org_id = ? ORDER BY created_at DESC, id DESC LIMIT ?',
        [$orgId, $limit]
    );
}

/** Formats a UTC datetime for display in Africa/Lagos time. */
function subscription_display_date(?DateTimeImmutable $date, string $format = 'j M Y'): string
{
    return $date ? $date->setTimezone(new DateTimeZone('Africa/Lagos'))->format($format) : '—';
}
