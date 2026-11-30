<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
if (isset($_COOKIE['associa8_admin_remember'])) {
    require_once __DIR__ . '/../inc/db.php';
    require_once __DIR__ . '/../inc/admin-remember-me.php';
    if (admin_restore_remembered_session($conn)) {
        header('Location: dashboard.php');
        exit;
    }
}

$loginError = '';
if (isset($_GET['error'])) {
    $errorCode = (int) $_GET['error'];
    $loginError = $errorCode === 2
        ? 'We could not save your remembered sign-in. Please try again.'
        : 'Incorrect username or password. Please try again.';
}
?>

<?php
$pageTitle = 'Administrator sign in — Associa8';
$assetBase = '../';
$authQuote = 'The secretariat, <em>in one place</em>.';
$authBlurb = 'Members, chapters, admissions, dues and records for your organisation, available to each officer according to their office.';
?>
<!doctype html>
<html lang="en" class="no-js">
  <head>
    <?php include __DIR__ . '/../inc/site-head.php'; ?>
  </head>
  <body class="site">
    <div class="auth">
      <?php include __DIR__ . '/../inc/auth-art.php'; ?>

      <main class="auth-panel" id="main">
        <div class="auth-box">
          <a class="back" href="../index.php"><iconify-icon icon="ph:arrow-left-bold"></iconify-icon> Back to website</a>
          <div>
            <h1>Welcome back</h1>
            <p class="sub">Sign in to administer your organisation.</p>
          </div>

          <nav class="auth-tabs" aria-label="Choose portal">
            <a href="../member-login.php">Member</a>
            <a href="index.php" aria-current="page">Administrator</a>
          </nav>

          <?php if ($loginError !== ''): ?>
            <div class="notice notice-error" role="alert"><iconify-icon icon="ph:warning-circle-fill"></iconify-icon><span><?php echo htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8'); ?></span></div>
          <?php endif; ?>

          <form class="auth-form" action="proc-login.php" method="POST">
            <div class="field">
              <label for="username">Username or email</label>
              <input type="text" id="username" name="username" placeholder="Your username or email" required autocomplete="username" autofocus />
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

          <p class="auth-foot">Forgotten your password? Contact your organisation’s Super Admin.</p>
          <p class="auth-foot">New organisation? <a href="../signup.php">Create your workspace</a></p>
        </div>
      </main>
    </div>
    <script src="../js/site.js?v=20261130-1"></script>
  </body>
</html>
