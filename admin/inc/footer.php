<footer class="admin-footer">
          <div>&copy; <?php echo date('Y'); ?> Associa8</div>
          <div class="footer-links">
            <a href="/associa8/index.php" target="_blank" rel="noopener">Associa8 website</a>
            <a href="/associa8/contact.php" target="_blank" rel="noopener">Contact Associa8</a>
          </div>
        </footer>

<div class="app-modal app-modal-info" id="appModal" aria-hidden="true">
  <div class="app-modal-backdrop" data-modal-close></div>
  <div class="app-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="appModalTitle" tabindex="-1">
    <button class="app-modal-close" type="button" data-modal-close aria-label="Close dialog">
      <i class="fa-solid fa-xmark" aria-hidden="true"></i>
    </button>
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
<script src="/associa8/js/modal.js?v=20261027-event-notices-1"></script>
<script>
  window.Associa8AdminIdentity = <?php echo json_encode([
      'organizationName' => (string) ($_SESSION['admin_organization_name'] ?? ''),
      'accountName' => (string) ($_SESSION['admin_name'] ?? ''),
      'role' => (string) ($_SESSION['admin_display_role'] ?? $_SESSION['admin_role'] ?? ''),
  ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
</script>
<script src="/associa8/js/admin-identity.js?v=20261130-1"></script>
<script src="/associa8/js/dashboard-tools.js"></script>