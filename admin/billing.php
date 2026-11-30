<?php
require_once 'inc/auth.php';
require_once '../inc/db.php';
require_once '../inc/paystack.php';
require_once '../inc/subscription.php';

$orgId = (int) ($_SESSION['org_id'] ?? 0);
$canPay = admin_has_permission('user_control'); // Super Admin only
$subscription = subscription_get($conn, $orgId);
$state = subscription_state($subscription);
$plans = subscription_plans();
$currentPlanKey = isset($plans[$state['plan']]) ? $state['plan'] : 'basic';
$payments = subscription_payments($conn, $orgId);
$paystackReady = associa8_paystack_enabled();
$notice = $_SESSION['billing_notice'] ?? null;
unset($_SESSION['billing_notice']);
if (empty($_SESSION['billing_csrf'])) {
    $_SESSION['billing_csrf'] = bin2hex(random_bytes(32));
}
$required = isset($_GET['required']) && !$state['has_access'];
$e = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Billing &amp; subscription - Associa8</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="shortcut icon" href="../images/fav-logo.png" type="image/x-icon" />
    <link rel="stylesheet" href="../css/preloader.css" />
    <link rel="stylesheet" href="../css/dashboard.css?v=20261013-org-settings-3" />
    <link rel="stylesheet" href="../css/theme.css?v=20261130-2" />
  </head>
  <body class="admin-body">
    <?php include('inc/preloader.php') ?>
    <div class="admin-layout">
      <?php include('inc/sidebar.php') ?>
      <div class="sidebar-overlay" id="sidebarOverlay"></div>
      <main class="admin-main">
        <header class="admin-header">
          <div class="header-left">
            <button class="header-toggle-btn" id="sidebarToggle" type="button" aria-label="Open menu">
              <i class="fa-solid fa-bars"></i>
            </button>
            <h1 class="page-title">Billing</h1>
          </div>
          <div class="header-right">
            <div class="admin-user-profile">
              <div class="avatar-badge"></div>
              <div class="user-info">
                <span class="user-name"></span>
                <span class="user-role"></span>
              </div>
            </div>
          </div>
        </header>

        <div class="dashboard-content">
          <div class="page-action-header">
            <div>
              <h2 class="page-title-main">Billing &amp; subscription</h2>
              <p class="page-subtitle">Your organisation’s Associa8 plan. Payments are processed securely by Paystack.</p>
            </div>
          </div>

          <?php if ($notice): ?>
            <div class="billing-notice <?php echo $notice['type'] === 'success' ? 'is-success' : 'is-error'; ?>" role="<?php echo $notice['type'] === 'success' ? 'status' : 'alert'; ?>">
              <i class="fa-solid <?php echo $notice['type'] === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>"></i>
              <span><?php echo $e($notice['text']); ?></span>
            </div>
          <?php endif; ?>

          <?php if ($required): ?>
            <div class="billing-notice is-error" role="alert">
              <i class="fa-solid fa-lock"></i>
              <span>
                <?php echo $canPay
                    ? 'Your organisation’s access has ended. Choose a plan below to continue using Associa8.'
                    : 'Your organisation’s subscription has ended. Ask your Super Admin to renew it to continue.'; ?>
              </span>
            </div>
          <?php endif; ?>

          <section class="billing-status">
            <div>
              <span class="billing-eyebrow">Current plan</span>
              <strong class="billing-plan-name"><?php echo $e($plans[$currentPlanKey]['name']); ?></strong>
              <span class="billing-plan-price"><?php echo $e(subscription_price_label((int) $plans[$currentPlanKey]['price'])); ?> / month</span>
            </div>
            <div>
              <span class="billing-eyebrow">Status</span>
              <span class="billing-badge <?php echo $state['has_access'] ? ($state['in_trial'] ? 'is-trial' : 'is-active') : 'is-expired'; ?>"><?php echo $e($state['label']); ?></span>
            </div>
            <div>
              <span class="billing-eyebrow"><?php echo $state['has_access'] ? ($state['in_trial'] ? 'Trial ends' : 'Paid until') : 'Access ended'; ?></span>
              <strong><?php echo $e(subscription_display_date($state['access_until'])); ?></strong>
              <?php if ($state['has_access']): ?>
                <span class="billing-muted"><?php echo (int) $state['days_left']; ?> day<?php echo $state['days_left'] === 1 ? '' : 's'; ?> left</span>
              <?php endif; ?>
            </div>
            <div>
              <span class="billing-eyebrow">Renewal</span>
              <strong><?php echo $state['auto_renew'] ? 'Automatic' : 'Manual'; ?></strong>
              <span class="billing-muted"><?php echo $state['auto_renew'] ? 'Paystack charges your card monthly.' : 'Pay for each month here.'; ?></span>
            </div>
          </section>

          <?php if (!$paystackReady): ?>
            <div class="billing-notice is-error" role="alert">
              <i class="fa-solid fa-plug-circle-xmark"></i>
              <span>Online payment is not configured yet. Add <code>ASSOCIA8_PAYSTACK_SECRET</code> to the server’s <code>.env</code> file.</span>
            </div>
          <?php endif; ?>

          <h3 class="billing-section-title"><?php echo $state['has_access'] ? 'Pay for the next month or change plan' : 'Choose a plan to continue'; ?></h3>
          <div class="billing-plans">
            <?php foreach ($plans as $planKey => $plan): ?>
              <?php $isCurrent = $planKey === $currentPlanKey; ?>
              <article class="billing-plan<?php echo $isCurrent ? ' is-current' : ''; ?>">
                <div class="billing-plan-head">
                  <h4><?php echo $e($plan['name']); ?></h4>
                  <?php if ($isCurrent): ?><span class="billing-chip">Current</span><?php endif; ?>
                </div>
                <p class="billing-plan-amount"><?php echo $e(subscription_price_label((int) $plan['price'])); ?><span> / month</span></p>
                <p class="billing-muted"><?php echo $e($plan['blurb']); ?></p>
                <ul>
                  <?php foreach (array_slice($plan['features'], 0, 4) as $feature): ?><li><?php echo $e($feature); ?></li><?php endforeach; ?>
                </ul>
                <?php if ($canPay): ?>
                  <form method="POST" action="proc-billing-checkout.php">
                    <input type="hidden" name="csrf_token" value="<?php echo $e($_SESSION['billing_csrf']); ?>" />
                    <input type="hidden" name="plan" value="<?php echo $e($planKey); ?>" />
                    <button type="submit" class="<?php echo $isCurrent ? 'btn-navy-filled' : 'btn-outline-primary'; ?>"<?php echo $paystackReady ? '' : ' disabled'; ?>>
                      <?php echo $isCurrent ? ($state['has_access'] ? 'Pay for next month' : 'Renew') : 'Switch to ' . $e($plan['name']); ?>
                      · <?php echo $e(subscription_price_label((int) $plan['price'])); ?>
                    </button>
                  </form>
                <?php endif; ?>
              </article>
            <?php endforeach; ?>
          </div>
          <?php if (!$canPay): ?>
            <p class="billing-muted">Only your organisation’s Super Admin can make payments or change the plan.</p>
          <?php else: ?>
            <p class="billing-muted">Each payment adds one month, starting when your current access ends, so paying early never loses days. Switching plan takes effect when the payment succeeds.</p>
          <?php endif; ?>

          <h3 class="billing-section-title">Payment history</h3>
          <div class="table-responsive-card">
            <table class="admin-table">
              <thead>
                <tr><th>Date</th><th>Plan</th><th>Amount</th><th>Period</th><th>Status</th><th>Reference</th></tr>
              </thead>
              <tbody>
                <?php if (!$payments): ?>
                  <tr><td colspan="6" class="billing-empty">No payments yet.</td></tr>
                <?php endif; ?>
                <?php foreach ($payments as $payment): ?>
                  <?php $paymentPlan = $plans[$payment['plan']]['name'] ?? ucfirst((string) $payment['plan']); ?>
                  <tr>
                    <td class="nowrap"><?php echo $e(subscription_display_date(subscription_parse($payment['paid_at'] ?? $payment['created_at']) ?? subscription_parse($payment['created_at']), 'j M Y, g:i a')); ?></td>
                    <td><?php echo $e($paymentPlan); ?></td>
                    <td class="nowrap"><?php echo $e('₦' . number_format(((int) $payment['amount_kobo']) / 100, 2)); ?></td>
                    <td class="nowrap"><?php echo $payment['period_start'] ? $e(subscription_display_date(subscription_parse($payment['period_start'])) . ' – ' . subscription_display_date(subscription_parse($payment['period_end']))) : '—'; ?></td>
                    <td><span class="badge-pill <?php echo $payment['status'] === 'success' ? 'status-active' : ($payment['status'] === 'failed' ? 'status-suspension' : 'status-pending'); ?>"><?php echo $e(ucfirst((string) $payment['status'])); ?></span></td>
                    <td class="nowrap billing-ref"><?php echo $e($payment['reference']); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

        <?php include('inc/footer.php') ?>
      </main>
    </div>
    <script src="../js/admin-sidebar.js?v=20261124-1"></script>
    <script src="../js/preloader.js?v=20261124-1"></script>
  </body>
</html>
