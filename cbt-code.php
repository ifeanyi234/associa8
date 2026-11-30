<?php
session_start();
$status = $_GET['status'] ?? '';
$message = $_GET['msg'] ?? '';
?>
<!doctype html>
<html lang="en" class="no-js">
  <head>
    <?php $pageTitle = 'Start your entrance assessment — Associa8'; include __DIR__ . '/inc/site-head.php'; ?>
  </head>
  <body class="site">
    <header class="exam-top">
      <a href="index.php" aria-label="Associa8 home"><img src="images/brand-logo-white.png" alt="Associa8" /></a>
      <a class="btn btn-ghost-dark btn-sm" href="index.php"><iconify-icon icon="ph:house-bold"></iconify-icon> Home</a>
    </header>
    <main class="exam-page" id="main">
      <section class="exam-card" aria-labelledby="cbtCodeHeading">
        <div class="exam-steps"><b>Step 1</b><span>of 3 · Request code</span></div>
        <div class="exam-icon" aria-hidden="true"><iconify-icon icon="ph:envelope-simple-open-duotone"></iconify-icon></div>
        <h1 id="cbtCodeHeading">Start your entrance assessment</h1>
        <p>Enter the email address on your application. We’ll send a one-time access code to that inbox.</p>
        <form action="proc-validate-cbt-email.php" method="POST">
          <div class="field">
            <label for="applicantEmail">Application email</label>
            <input type="email" id="applicantEmail" name="email" autocomplete="email" placeholder="you@example.com" required />
          </div>
          <button class="btn btn-ink btn-block" type="submit">Email me my access code <iconify-icon icon="ph:arrow-right-bold"></iconify-icon></button>
        </form>
      </section>
    </main>

    <div class="app-modal app-modal-info" id="appModal" aria-hidden="true">
      <div class="app-modal-backdrop" data-modal-close></div>
      <div class="app-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="appModalTitle" tabindex="-1">
        <button class="app-modal-close" type="button" data-modal-close aria-label="Close dialog">&times;</button>
        <div class="app-modal-icon" aria-hidden="true"></div>
        <h2 class="app-modal-title" id="appModalTitle"></h2>
        <p class="app-modal-message"></p>
        <p class="app-modal-details" hidden></p>
        <div class="app-modal-actions">
          <button class="app-modal-button app-modal-cancel" type="button" data-modal-close>Close</button>
          <button class="app-modal-button app-modal-confirm" type="button" data-modal-confirm-action hidden>Confirm</button>
        </div>
      </div>
    </div>
    <script src="/associa8/js/modal.js?v=20261009-1"></script>
    <script>
      window.addEventListener("DOMContentLoaded", () => {
        const params = new URLSearchParams(window.location.search);
        const status = params.get("status");
        if (status && window.AppModal) {
          const success = status === "success";
          window.AppModal.open({
            type: success ? "success" : "error",
            heading: success ? "Email accepted" : "Email not accepted",
            body: params.get("msg") || "Please check your details and try again.",
          });
          window.history.replaceState({}, document.title, window.location.pathname);
        }
      });
    </script>
  </body>
</html>
