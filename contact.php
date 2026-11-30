<?php
session_start();
if (empty($_SESSION['contact_csrf'])) {
    $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
}
$pageTitle = 'Contact & walkthroughs — Associa8';
$pageDescription = 'Talk to the Associa8 team or book a walkthrough for your executive council.';
$activeNav = 'contact';
$orgTypes = require __DIR__ . '/inc/org-types.php';
$status = (string) ($_GET['status'] ?? '');
$statusMessage = (string) ($_GET['msg'] ?? '');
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
          <nav class="crumbs" aria-label="Breadcrumb"><a href="index.php">Home</a><span>/</span><span>Contact</span></nav>
          <h1 class="display h-xl">Let’s talk about <em>your organisation</em>.</h1>
          <p class="lede">Ask a question, request a walkthrough for your executive council, or tell us about a migration. We read every message.</p>
        </div>
      </section>

      <section class="section" id="enquiry">
        <div class="wrap contact-grid">
          <aside class="contact-aside reveal">
            <span class="eyebrow">How we can help</span>
            <h2 class="display h-md" style="margin: 0.75rem 0 0.5rem">A walkthrough tailored to how you’re governed.</h2>
            <div class="contact-item">
              <span class="ico"><iconify-icon icon="ph:presentation-chart-duotone"></iconify-icon></span>
              <div><strong>Executive walkthrough</strong><span>We show your council the register, chapters, intake and dues, set up like yours.</span></div>
            </div>
            <div class="contact-item">
              <span class="ico"><iconify-icon icon="ph:database-duotone"></iconify-icon></span>
              <div><strong>Moving your records</strong><span>Bring an existing register or applicant list across from spreadsheets.</span></div>
            </div>
            <div class="contact-item">
              <span class="ico"><iconify-icon icon="ph:lifebuoy-duotone"></iconify-icon></span>
              <div><strong>Already a customer?</strong><span>Sign in and message your organisation’s secretariat, or write to us here.</span></div>
            </div>
          </aside>

          <form class="card-form reveal" method="POST" action="proc-contact.php" novalidate>
            <?php if ($status === 'sent'): ?>
              <div class="notice notice-ok" role="status"><iconify-icon icon="ph:check-circle-fill"></iconify-icon><span>Thank you — your message is on its way. We’ll reply to the email address you gave us.</span></div>
            <?php elseif ($status === 'error'): ?>
              <div class="notice notice-error" role="alert"><iconify-icon icon="ph:warning-circle-fill"></iconify-icon><span><?php echo htmlspecialchars($statusMessage !== '' ? $statusMessage : 'Your message could not be sent. Please try again.', ENT_QUOTES, 'UTF-8'); ?></span></div>
            <?php endif; ?>

            <div>
              <h2 class="display h-md">Send us a message</h2>
              <p style="color: var(--text-2); margin-top: 0.35rem">Fields marked <span style="color: var(--brass-600)">*</span> are required.</p>
            </div>

            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['contact_csrf'], ENT_QUOTES, 'UTF-8'); ?>" />
            <div class="hp" aria-hidden="true">
              <label for="website">Leave this field empty</label>
              <input type="text" id="website" name="website" tabindex="-1" autocomplete="off" />
            </div>

            <div class="form-grid">
              <div class="field">
                <label for="fullName">Full name <span class="req">*</span></label>
                <input type="text" id="fullName" name="fullName" autocomplete="name" required maxlength="120" />
              </div>
              <div class="field">
                <label for="email">Email <span class="req">*</span></label>
                <input type="email" id="email" name="email" autocomplete="email" required maxlength="150" />
              </div>
              <div class="field">
                <label for="orgName">Organisation <span class="req">*</span></label>
                <input type="text" id="orgName" name="orgName" autocomplete="organization" required maxlength="150" />
              </div>
              <div class="field">
                <label for="orgType">Type of organisation <span class="req">*</span></label>
                <select id="orgType" name="orgType" required>
                  <option value="" selected disabled>Select a type</option>
                  <?php foreach ($orgTypes as $key => [$label]): ?>
                    <option value="<?php echo $key; ?>"><?php echo htmlspecialchars($label); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="field">
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone" autocomplete="tel" maxlength="40" />
              </div>
              <div class="field">
                <label for="location">City / country</label>
                <input type="text" id="location" name="location" placeholder="e.g. Lagos, Nigeria" maxlength="120" />
              </div>
              <div class="field full">
                <label for="message">How can we help? <span class="req">*</span></label>
                <textarea id="message" name="message" required maxlength="5000" placeholder="Tell us about your organisation: how many members and chapters, and what you’d like to see."></textarea>
              </div>
            </div>
            <button type="submit" class="btn btn-ink">Send message <iconify-icon icon="ph:paper-plane-tilt-bold"></iconify-icon></button>
          </form>
        </div>
      </section>
    </main>

    <?php include __DIR__ . '/inc/site-footer.php'; ?>
  </body>
</html>
