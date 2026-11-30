<?php
session_start();
$loginError = '';
if (isset($_GET['error'])) {
    $errorCode = (int) $_GET['error'];
    if ($errorCode === 1) {
        $loginError = 'Please enter both your email and password.';
    } elseif ($errorCode === 2) {
        $loginError = 'This member account has not been assigned a password yet. Please contact the association.';
    } elseif ($errorCode === 3) {
        $loginError = 'This member account is suspended and cannot log in.';
    } elseif ($errorCode === 4) {
        $loginError = 'We could not save your sign-in session. Please try again.';
    } else {
        $loginError = 'Incorrect email or password. Please try again.';
    }
}
?>

<?php
$pageTitle = 'Member sign in — Associa8';
$assetBase = '';
$authQuote = 'Your membership, <em>in your pocket</em>.';
$authBlurb = 'Pay dues and levies, book seats at functions, read your organisation’s documents and write to the secretariat.';
?>
<!doctype html>
<html lang="en" class="no-js">
  <head>
    <?php include __DIR__ . '/inc/site-head.php'; ?>
  </head>
  <body class="site">
    <div class="auth">
      <?php include __DIR__ . '/inc/auth-art.php'; ?>

      <main class="auth-panel" id="main">
        <div class="auth-box">
          <a class="back" href="index.php"><iconify-icon icon="ph:arrow-left-bold"></iconify-icon> Back to website</a>
          <div>
            <h1>Member sign in</h1>
            <p class="sub">Use the email address your organisation has on record.</p>
          </div>

          <nav class="auth-tabs" aria-label="Choose portal">
            <a href="member-login.php" aria-current="page">Member</a>
            <a href="admin/index.php">Administrator</a>
          </nav>

          <?php if ($loginError !== ''): ?>
            <div class="notice notice-error" role="alert"><iconify-icon icon="ph:warning-circle-fill"></iconify-icon><span><?php echo htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8'); ?></span></div>
          <?php endif; ?>

          <form class="auth-form" action="proc-member-login.php" method="POST">
            <div class="field">
              <label for="email">Email</label>
              <input type="email" id="email" name="email" placeholder="you@example.com" required autocomplete="email" autofocus />
            </div>
            <div class="field">
              <label for="password">Password</label>
              <div class="password-wrap">
                <input type="password" id="password" name="password" placeholder="Your password" required autocomplete="current-password" />
                <button type="button" data-toggle-password="password" aria-label="Show password" aria-pressed="false"><iconify-icon icon="ph:eye"></iconify-icon></button>
              </div>
            </div>
            <div class="auth-row">
              <label class="check"><input type="checkbox" id="remember" name="remember" value="1" /> Keep me signed in for 30 days</label>
            </div>
            <button type="submit" class="btn btn-ink btn-block">Sign in <iconify-icon icon="ph:arrow-right-bold"></iconify-icon></button>
          </form>

          <p class="auth-foot">No password yet, or forgotten it? Contact your organisation’s secretariat.</p>
        </div>
      </main>
    </div>
    <script src="js/site.js?v=20261130-1"></script>
  </body>
</html>
