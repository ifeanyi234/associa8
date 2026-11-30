<?php
/**
 * Public site header + mobile drawer.
 * $activeNav: 'home' | 'platform' | 'pricing' | 'about' | 'contact'
 */
$activeNav = $activeNav ?? '';
$navItems = [
    'platform' => ['index.php#platform', 'Platform'],
    'who' => ['index.php#who', 'Who it’s for'],
    'pricing' => ['pricing.php', 'Pricing'],
    'about' => ['about.php', 'About'],
    'contact' => ['contact.php', 'Contact'],
];
$navCurrent = static fn (string $key): string => $key === $activeNav ? ' aria-current="page"' : '';
?>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header" id="siteHeader">
  <div class="wrap nav">
    <a href="index.php" class="nav-logo" aria-label="Associa8 home">
      <img src="images/brand-logo-white.png" alt="Associa8" />
    </a>

    <nav aria-label="Main">
      <ul class="nav-links">
        <?php foreach ($navItems as $key => [$href, $label]): ?>
          <li><a href="<?php echo $href; ?>"<?php echo $navCurrent($key); ?>><?php echo $label; ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="nav-actions">
      <div class="signin-menu" id="signinMenu">
        <button type="button" aria-haspopup="true" aria-expanded="false" aria-controls="signinPop">
          Sign in <iconify-icon icon="ph:caret-down-bold"></iconify-icon>
        </button>
        <div class="signin-pop" id="signinPop" role="menu">
          <a href="member-login.php" role="menuitem">
            <span class="ico"><iconify-icon icon="ph:user-circle-duotone"></iconify-icon></span>
            <strong>Member portal</strong>
            <span>Dues, events, documents, messages</span>
          </a>
          <a href="admin/index.php" role="menuitem">
            <span class="ico"><iconify-icon icon="ph:shield-star-duotone"></iconify-icon></span>
            <strong>Administration</strong>
            <span>Secretariat, executives and chapter admins</span>
          </a>
        </div>
      </div>
      <a href="signup.php" class="btn btn-brass btn-sm">Create your organisation</a>
    </div>

    <button class="nav-toggle" id="navToggle" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="drawer">
      <iconify-icon icon="ph:list-bold"></iconify-icon>
    </button>
  </div>
</header>

<div class="drawer" id="drawer" aria-hidden="true">
  <div class="drawer-backdrop" data-drawer-close></div>
  <div class="drawer-panel" role="dialog" aria-modal="true" aria-label="Menu">
    <div class="drawer-top">
      <img src="images/brand-logo-white.png" alt="Associa8" />
      <button class="drawer-close" type="button" data-drawer-close aria-label="Close menu">
        <iconify-icon icon="ph:x-bold"></iconify-icon>
      </button>
    </div>
    <nav class="drawer-links" aria-label="Mobile">
      <a href="index.php">Home</a>
      <?php foreach ($navItems as $key => [$href, $label]): ?>
        <a href="<?php echo $href; ?>"<?php echo $navCurrent($key); ?>><?php echo $label; ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="drawer-actions">
      <a href="signup.php" class="btn btn-brass">Create your organisation</a>
      <a href="member-login.php" class="btn btn-ghost-dark">Member sign in</a>
      <a href="admin/index.php" class="btn btn-ghost-dark">Admin sign in</a>
    </div>
  </div>
</div>
