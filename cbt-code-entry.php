<?php
session_start();
if (empty($_SESSION['applicant_code_request']) || empty($_SESSION['applicant_email']) || !isset($_SESSION['applicant_admission_id'])) {
    header('Location: cbt-code.php?status=error&msg=' . urlencode('Enter your application email first so we can request an access code.'));
    exit;
}
$status = $_GET['status'] ?? '';
$message = $_GET['msg'] ?? '';
?>
<!doctype html>
<html lang="en" class="no-js">
  <head>
    <?php $pageTitle = 'Enter your access code — Associa8'; include __DIR__ . '/inc/site-head.php'; ?>
  </head>
  <body class="site">
    <header class="exam-top">
      <a href="index.php" aria-label="Associa8 home"><img src="images/brand-logo-white.png" alt="Associa8" /></a>
      <a class="btn btn-ghost-dark btn-sm" href="index.php"><iconify-icon icon="ph:house-bold"></iconify-icon> Home</a>
    </header>
    <main class="exam-page" id="main">
      <section class="exam-card" aria-labelledby="cbtCodeHeading">
        <div class="exam-steps"><b>Step 2</b><span>of 3 · Verify code</span></div>
        <div class="exam-icon" aria-hidden="true"><iconify-icon icon="ph:key-duotone"></iconify-icon></div>
        <h1 id="cbtCodeHeading">Enter your access code</h1>
        <p>Check your email for a six-character code. Your exam timer starts as soon as the code is accepted.</p>
        <form action="proc-validate-cbt-code.php" method="POST">
          <div class="code-boxes" role="group" aria-label="Six-character access code">
            <?php for ($index = 1; $index <= 6; $index++): ?>
              <input class="code-box" id="code<?php echo $index; ?>" name="code[]" type="text" inputmode="text" maxlength="1" autocomplete="one-time-code" aria-label="Character <?php echo $index; ?>" required />
            <?php endfor; ?>
          </div>
          <button class="btn btn-ink btn-block" type="submit">Begin assessment <iconify-icon icon="ph:arrow-right-bold"></iconify-icon></button>
          <p class="field-hint" style="text-align: center">No code? Make sure you used the email on your application, or <a href="cbt-code.php">request a new code</a>.</p>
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
        const boxes = [...document.querySelectorAll(".code-box")];
        boxes[0]?.focus();
        boxes.forEach((box, index) => {
          box.addEventListener("input", () => {
            box.value = box.value.replace(/[^a-z0-9]/gi, "").toUpperCase();
            if (box.value && boxes[index + 1]) boxes[index + 1].focus();
          });
          box.addEventListener("keydown", (event) => {
            if (event.key === "Backspace" && !box.value && boxes[index - 1]) boxes[index - 1].focus();
          });
        });

        const params = new URLSearchParams(window.location.search);
        const status = params.get("status");
        if (status && window.AppModal) {
          const success = status === "success";
          window.AppModal.open({
            type: success ? "success" : "error",
            heading: success ? "Code sent" : "Code not accepted",
            body: params.get("msg") || "Please check the code and try again.",
          });
          window.history.replaceState({}, document.title, window.location.pathname);
        }
      });
    </script>
  </body>
</html>
