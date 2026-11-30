<?php $footerYear = date('Y'); ?>
<footer class="site-footer">
  <div class="wrap">
    <div class="footer-grid">
      <div class="footer-brand">
        <img src="images/brand-logo-white.png" alt="Associa8" />
        <p>
          The administration platform for fraternities, sororities, societies and
          associations. Every organisation runs in its own secure workspace.
        </p>
      </div>
      <div>
        <h4>Platform</h4>
        <ul>
          <li><a href="index.php#platform">Membership &amp; chapters</a></li>
          <li><a href="index.php#admissions">Admissions &amp; CBT</a></li>
          <li><a href="index.php#platform">Dues &amp; levies</a></li>
          <li><a href="index.php#portal">Member portal</a></li>
          <li><a href="index.php#governance">Roles &amp; governance</a></li>
        </ul>
      </div>
      <div>
        <h4>Organisation</h4>
        <ul>
          <li><a href="about.php">About Associa8</a></li>
          <li><a href="pricing.php">Pricing</a></li>
          <li><a href="contact.php">Contact &amp; demo</a></li>
          <li><a href="about.php#faq">FAQ</a></li>
        </ul>
      </div>
      <div>
        <h4>Get started</h4>
        <ul>
          <li><a href="signup.php">Create your organisation</a></li>
          <li><a href="member-login.php">Member sign in</a></li>
          <li><a href="admin/index.php">Admin sign in</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; <?php echo $footerYear; ?> Associa8. All rights reserved.</span>
      <span>Built for the people who keep organisations running.</span>
    </div>
  </div>
</footer>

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
<script src="js/modal.js?v=20261016-3"></script>
<script src="js/site.js?v=20261130-1"></script>
