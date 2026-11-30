<?php
/** Left-hand brand panel for the sign-in screens. Expects $assetBase, $authQuote, $authBlurb. */
$assetBase = $assetBase ?? '';
?>
<aside class="auth-art" style="--auth-image: url('<?php echo $assetBase; ?>images/login-bg.png')">
  <a href="<?php echo $assetBase; ?>index.php" aria-label="Associa8 home"><img class="logo" src="<?php echo $assetBase; ?>images/brand-logo-white.png" alt="Associa8" /></a>
  <div>
    <blockquote><?php echo $authQuote; ?></blockquote>
    <p><?php echo htmlspecialchars($authBlurb, ENT_QUOTES, 'UTF-8'); ?></p>
  </div>
  <div class="auth-points">
    <span><iconify-icon icon="ph:lock-key-fill"></iconify-icon> Private workspace per organisation</span>
    <span><iconify-icon icon="ph:shield-check-fill"></iconify-icon> Access scoped to your office</span>
  </div>
</aside>
