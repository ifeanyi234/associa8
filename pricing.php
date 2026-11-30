<?php
$pageTitle = 'Pricing — Associa8';
$pageDescription = 'Simple monthly plans for fraternities, societies and associations. One flat price per organisation.';
$activeNav = 'pricing';
$plans = require __DIR__ . '/inc/plans.php';

// [feature, basic, professional, elite]; true/false or a short text value.
$compare = [
    'Membership' => [
        ['Member registry & directory', true, true, true],
        ['Member self-service portal', true, true, true],
        ['Titles and offices', true, true, true],
        ['Profile photos & member codes', true, true, true],
        ['Suspension & reinstatement records', false, false, true],
    ],
    'Structure & roles' => [
        ['Zones & sub-zones (regions, chapters)', false, true, true],
        ['Admin accounts by invitation', true, true, true],
        ['Zonal admin roles', false, true, true],
        ['Sub-zonal admin roles', false, false, true],
    ],
    'Admissions' => [
        ['Applicant pipeline & status tracking', false, true, true],
        ['CBT entrance exams with emailed access codes', false, true, true],
        ['Bulk applicant and question imports', false, false, true],
    ],
    'Finance' => [
        ['Annual dues per zone & sub-zone', false, true, true],
        ['One-off levies', false, true, true],
        ['Online payments via Paystack', false, true, true],
        ['Offline payment recording', true, true, true],
    ],
    'Engagement' => [
        ['Attendance records', true, true, true],
        ['Document library', true, true, true],
        ['Events with bookings & waitlists', false, true, true],
        ['Member–secretariat messaging', false, false, true],
    ],
    'Support' => [
        ['Email support', true, true, true],
        ['Priority onboarding', false, false, true],
    ],
];
$cell = static function ($value): string {
    if ($value === true) {
        return '<iconify-icon class="yes" icon="ph:check-circle-fill" aria-label="Included"></iconify-icon>';
    }
    if ($value === false) {
        return '<span class="no" aria-label="Not included">—</span>';
    }
    return htmlspecialchars((string) $value);
};
?>
<!doctype html>
<html lang="en" class="no-js">
  <head>
    <?php include __DIR__ . '/inc/site-head.php'; ?>
  </head>
  <body class="site">
    <?php include __DIR__ . '/inc/site-header.php'; ?>

    <main id="main">
      <section class="page-hero">
        <div class="wrap">
          <nav class="crumbs" aria-label="Breadcrumb"><a href="index.php">Home</a><span>/</span><span>Pricing</span></nav>
          <h1 class="display h-xl">Plans that grow <em>with your roll</em>.</h1>
          <p class="lede">One flat monthly price per organisation, however many chapters you run. Basic is free for the first 30 days, and you can change plan from your billing page at any time.</p>
        </div>
      </section>

      <section class="section" style="padding-top: clamp(3rem, 6vw, 4.5rem)">
        <div class="wrap">
          <div class="plans">
            <?php foreach ($plans as $planKey => $plan): ?>
              <article class="plan reveal<?php echo !empty($plan['featured']) ? ' featured' : ''; ?>">
                <?php if (!empty($plan['featured'])): ?><span class="plan-tag">Most chosen</span><?php endif; ?>
                <h3><?php echo htmlspecialchars($plan['name']); ?></h3>
                <p class="plan-desc"><?php echo htmlspecialchars($plan['blurb']); ?></p>
                <div class="plan-price"><strong>₦<?php echo number_format((int) $plan['price']); ?></strong><span>/ month</span></div>
                <?php if (!empty($plan['trial_days'])): ?><p class="plan-trial"><iconify-icon icon="ph:gift-duotone"></iconify-icon> First <?php echo (int) $plan['trial_days']; ?> days free</p><?php endif; ?>
                <ul class="ticks">
                  <?php foreach ($plan['features'] as $feature): ?><li><?php echo htmlspecialchars($feature); ?></li><?php endforeach; ?>
                </ul>
                <a href="signup.php?plan=<?php echo urlencode($planKey); ?>" class="btn <?php echo !empty($plan['featured']) ? 'btn-brass' : 'btn-ink'; ?> btn-block">Choose <?php echo htmlspecialchars($plan['name']); ?></a>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <section class="section section-white">
        <div class="wrap">
          <div class="section-head center reveal">
            <span class="eyebrow">Compare</span>
            <h2 class="display h-lg">Every feature, <em>side by side</em>.</h2>
          </div>
          <div class="table-scroll reveal">
            <table class="compare">
              <thead>
                <tr>
                  <th scope="col">Feature</th>
                  <?php foreach ($plans as $plan): ?><th scope="col"><?php echo htmlspecialchars($plan['name']); ?></th><?php endforeach; ?>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($compare as $group => $rows): ?>
                  <tr class="group"><td colspan="4"><?php echo htmlspecialchars($group); ?></td></tr>
                  <?php foreach ($rows as [$label, $basic, $pro, $elite]): ?>
                    <tr>
                      <td><?php echo htmlspecialchars($label); ?></td>
                      <td><?php echo $cell($basic); ?></td>
                      <td><?php echo $cell($pro); ?></td>
                      <td><?php echo $cell($elite); ?></td>
                    </tr>
                  <?php endforeach; ?>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <section class="section" id="faq">
        <div class="wrap faq">
          <div class="reveal">
            <span class="eyebrow">Billing questions</span>
            <h2 class="display h-lg" style="margin-top: 1rem">Plain answers about <em>plans</em>.</h2>
          </div>
          <div class="faq-list reveal">
            <details open>
              <summary>Is the price per member or per organisation?</summary>
              <p>Per organisation. Your monthly price covers your whole organisation, including every zone and chapter, on the plan you choose.</p>
            </details>
            <details>
              <summary>Do member dues pass through Associa8?</summary>
              <p>Members pay dues and levies online through Paystack from their portal, and treasurers can also record payments received offline. Your Associa8 subscription is billed separately from your members’ dues.</p>
            </details>
            <details>
              <summary>How does the free trial work?</summary>
              <p>Organisations that start on Basic get their first 30 days free, with no card required. Before the trial ends, your Super Admin pays from the Billing page to keep access. Professional and Elite are activated with their first monthly payment.</p>
            </details>
            <details>
              <summary>How do we pay, and can we change plans?</summary>
              <p>Your Super Admin pays monthly in naira through Paystack from the Billing page. Paying for a different plan switches you to it, and paying early simply adds the month on after your current one, so no days are lost.</p>
            </details>
            <details>
              <summary>We need something bespoke for a national body.</summary>
              <p>Talk to us about onboarding several regions at once, migrating historic records, or training your executive council.</p>
            </details>
          </div>
        </div>
      </section>

      <section class="section" style="padding-top: 0">
        <div class="wrap">
          <div class="cta-band reveal">
            <div>
              <h2 class="display h-lg">Not sure which plan <em>fits</em>?</h2>
              <p class="lede">Tell us how your organisation is structured and we will recommend one.</p>
            </div>
            <div class="cta-actions">
              <a href="contact.php" class="btn btn-brass">Talk to us</a>
              <a href="signup.php" class="btn btn-ghost-dark">Create your organisation</a>
            </div>
          </div>
        </div>
      </section>
    </main>

    <?php include __DIR__ . '/inc/site-footer.php'; ?>
  </body>
</html>
