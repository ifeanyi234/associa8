<?php if (!isset($_SESSION['member_id'])): ?>
<script defer src="/associa8/js/admin-notifications.js?v=20261024-1"></script>
<?php endif; ?>
<?php $currentAdminPage = basename((string) ($_SERVER['SCRIPT_NAME'] ?? '')); ?>
<aside class="admin-sidebar" id="adminSidebar">
        <?php
          $tenantName = trim((string) ($_SESSION['admin_organization_name'] ?? '')) ?: 'Your organisation';
          $tenantTypes = require __DIR__ . '/../../inc/org-types.php';
          $tenantTypeKey = (string) ($_SESSION['admin_organization_type'] ?? '');
          $tenantType = $tenantTypes[$tenantTypeKey][0] ?? ($tenantTypeKey !== '' ? ucwords(str_replace(['-', '_'], ' ', $tenantTypeKey)) : 'Organisation');
          $tenantWords = preg_split('/\s+/', $tenantName) ?: [];
          $tenantInitials = strtoupper(substr($tenantWords[0] ?? 'A', 0, 1) . substr($tenantWords[1] ?? '', 0, 1));
        ?>
        <div class="sidebar-brand">
          <a href="dashboard.php" aria-label="Associa8 dashboard"><img src="../images/brand-logo-white.png" alt="Associa8" class="sidebar-brand-logo" /></a>
          <div class="tenant-card" title="<?php echo htmlspecialchars($tenantName, ENT_QUOTES, 'UTF-8'); ?>">
            <span class="tenant-mark" aria-hidden="true"><?php echo htmlspecialchars($tenantInitials, ENT_QUOTES, 'UTF-8'); ?></span>
            <span class="tenant-text">
              <strong><?php echo htmlspecialchars($tenantName, ENT_QUOTES, 'UTF-8'); ?></strong>
              <small><?php echo htmlspecialchars($tenantType, ENT_QUOTES, 'UTF-8'); ?></small>
            </span>
          </div>
        </div>

        <ul class="sidebar-menu">
          <?php if (admin_has_permission('dashboard')): ?>
          <!-- Dashboard (Single Link) -->
          <li class="sidebar-item">
            <a href="dashboard.php" class="sidebar-link">
              <div class="sidebar-link-content">
                <i class="fa-solid fa-cube"></i>
                <span>Dashboard</span>
              </div>
            </a>
          </li>
          <?php endif; ?>

          <?php if (admin_has_permission('members_view')): ?>
          <!-- Membership (Dropdown) -->
          <li class="sidebar-item dropdown">
            <a href="javascript:void(0)" class="sidebar-link">
              <div class="sidebar-link-content">
                <i class="fa-solid fa-users"></i>
                <span>Membership</span>
              </div>
              <i class="fa-solid fa-chevron-right sidebar-arrow"></i>
            </a>
            <ul class="sidebar-submenu">
              <li>
                <a href="member-directory.php" class="sidebar-link">
                  <div class="sidebar-link-content">
                    <i class="fa-solid fa-users"></i>
                    <span>Membership Directory</span>
                  </div>
                </a>
              </li>
              <?php if (admin_has_permission('membership_structure')): ?>
              <li>
                <a href="titles-hierarchy.php" class="sidebar-link">
                  <div class="sidebar-link-content">
                    <i class="fa-solid fa-user-gear"></i>
                    <span>Titles & Hierarchy</span>
                  </div>
                </a>
              </li>
              <li>
                <a href="zones.php" class="sidebar-link">
                  <div class="sidebar-link-content">
                    <i class="fa-solid fa-location-dot"></i>
                    <span>Zones & Sub-Zones</span>
                  </div>
                </a>
              </li>
              <li>
                <a href="suspension.php" class="sidebar-link">
                  <div class="sidebar-link-content">
                    <i class="fa-solid fa-gavel"></i>
                    <span>Suspensions</span>
                  </div>
                </a>
              </li>
              <?php endif; ?>
            </ul>
          </li>
          <?php endif; ?>

          <?php if (admin_has_permission('admission')): ?>
          <!-- Admissions (Dropdown) -->
          <li class="sidebar-item dropdown">
            <a href="javascript:void(0)" class="sidebar-link">
              <div class="sidebar-link-content">
                <i class="fa-solid fa-graduation-cap"></i>
                <span>Admissions</span>
              </div>
              <i class="fa-solid fa-chevron-right sidebar-arrow"></i>
            </a>
            <ul class="sidebar-submenu">
              <li>
                <a href="admission-management.php" class="sidebar-link">
                  <div class="sidebar-link-content">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <span>All Admissions</span>
                  </div>
                </a>
              </li>
              <?php if (admin_has_permission('admin_only')): ?>
              <li>
                <a href="portal-settings.php" class="sidebar-link">
                  <div class="sidebar-link-content">
                    <i class="fa-solid fa-sliders"></i>
                    <span>Portal Settings</span>
                  </div>
                </a>
              </li>
              <?php endif; ?>
            </ul>
          </li>
          <?php endif; ?>

          <?php if (admin_has_permission('cbt_management')): ?>
          <!-- CBT Management (Dropdown) -->
          <li class="sidebar-item dropdown">
            <a href="javascript:void(0)" class="sidebar-link">
              <div class="sidebar-link-content">
                <i class="fa-solid fa-file-lines"></i>
                <span>CBT Management</span>
              </div>
              <i class="fa-solid fa-chevron-right sidebar-arrow"></i>
            </a>
            <ul class="sidebar-submenu">
              <li>
                <a href="cbt-applicants.php" class="sidebar-link">
                  <div class="sidebar-link-content">
                    <i class="fa-solid fa-user-check"></i>
                    <span>Applicant</span>
                  </div>
                </a>
              </li>
              <li>
                <a href="cbt-questions.php" class="sidebar-link">
                  <div class="sidebar-link-content">
                    <i class="fa-solid fa-circle-question"></i>
                    <span>Question</span>
                  </div>
                </a>
              </li>
              <li>
                <a href="cbt-results.php" class="sidebar-link">
                  <div class="sidebar-link-content">
                    <i class="fa-solid fa-table-cells-large"></i>
                    <span>Result</span>
                  </div>
                </a>
              </li>
            </ul>
          </li>
          <?php endif; ?>

          <?php if (admin_has_permission('finance')): ?>
          <!-- Financial (Dropdown) -->
          <li class="sidebar-item dropdown">
            <a href="javascript:void(0)" class="sidebar-link">
              <div class="sidebar-link-content">
                <i class="fa-solid fa-chart-column"></i>
                <span>Financial</span>
              </div>
              <i class="fa-solid fa-chevron-right sidebar-arrow"></i>
            </a>
            <ul class="sidebar-submenu">
              <li>
                <a href="financial.php" class="sidebar-link">
                  <div class="sidebar-link-content">
                    <i class="fa-solid fa-money-bill-wave"></i>
                    <span>Financial Dashboard</span>
                  </div>
                </a>
              </li>
            </ul>
          </li>
          <?php endif; ?>

          <?php if (admin_has_permission('attendance')): ?>
          <!-- Attendance (Dropdown) -->
          <li class="sidebar-item dropdown <?php echo in_array($currentAdminPage, ['attendance.php', 'add-attendance.php'], true) ? 'open' : ''; ?>">
            <a href="javascript:void(0)" class="sidebar-link">
              <div class="sidebar-link-content">
                <i class="fa-solid fa-calendar-check"></i>
                <span>Attendance</span>
              </div>
              <i class="fa-solid fa-chevron-right sidebar-arrow"></i>
            </a>
            <ul class="sidebar-submenu">
              <li>
                <a href="attendance.php" class="sidebar-link <?php echo $currentAdminPage === 'attendance.php' ? 'active' : ''; ?>" <?php echo $currentAdminPage === 'attendance.php' ? 'aria-current="page"' : ''; ?>>
                  <div class="sidebar-link-content">
                    <i class="fa-solid fa-calendar-days"></i>
                    <span>Attendance Manager</span>
                  </div>
                </a>
              </li>
            </ul>
          </li>
          <?php endif; ?>

          <?php if (admin_has_permission('events')): ?>
          <!-- Events -->
          <li class="sidebar-item">
            <a href="events.php" class="sidebar-link <?php echo $currentAdminPage === 'events.php' ? 'active' : ''; ?>" <?php echo $currentAdminPage === 'events.php' ? 'aria-current="page"' : ''; ?>>
              <div class="sidebar-link-content">
                <i class="fa-solid fa-calendar-days"></i>
                <span>Events</span>
              </div>
            </a>
          </li>
          <?php endif; ?>

          <?php if (admin_has_permission('document')): ?>
          <!-- Document (Dropdown) -->
          <li class="sidebar-item dropdown">
            <a href="javascript:void(0)" class="sidebar-link">
              <div class="sidebar-link-content">
                <i class="fa-solid fa-folder-open"></i>
                <span>Document</span>
              </div>
              <i class="fa-solid fa-chevron-right sidebar-arrow"></i>
            </a>
            <ul class="sidebar-submenu">
              <li>
                <a href="upload-document.php" class="sidebar-link">
                  <div class="sidebar-link-content">
                    <i class="fa-solid fa-folder-plus"></i>
                    <span>Add Files & Documents</span>
                  </div>
                </a>
              </li>
              <li>
                <a href="documents.php" class="sidebar-link">
                  <div class="sidebar-link-content">
                    <i class="fa-solid fa-folder"></i>
                    <span>Document Manager</span>
                  </div>
                </a>
              </li>
            </ul>
          </li>
          <?php endif; ?>

          <?php if (admin_has_permission('user_control')): ?>
          <!-- Administration (Dropdown) -->
          <li class="sidebar-item dropdown">
            <a href="javascript:void(0)" class="sidebar-link">
              <div class="sidebar-link-content">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Administration</span>
              </div>
              <i class="fa-solid fa-chevron-right sidebar-arrow"></i>
            </a>
            <ul class="sidebar-submenu">
              <li>
                <a href="user-controls.php" class="sidebar-link">
                  <div class="sidebar-link-content">
                    <i class="fa-solid fa-user-shield"></i>
                    <span>User Control</span>
                  </div>
                </a>
              </li>
              <li>
                <a href="billing.php" class="sidebar-link">
                  <div class="sidebar-link-content">
                    <i class="fa-solid fa-credit-card"></i>
                    <span>Billing &amp; Plan</span>
                  </div>
                </a>
              </li>
            </ul>
          </li>
          <?php endif; ?>

          <?php if (admin_has_permission('messages')): ?>
          <!-- Communication (Dropdown) -->
          <li class="sidebar-item dropdown <?php echo $currentAdminPage === 'messages.php' ? 'open' : ''; ?>">
            <a href="javascript:void(0)" class="sidebar-link">
              <div class="sidebar-link-content">
                <i class="fa-solid fa-comment-dots"></i>
                <span>Communication</span>
              </div>
              <i class="fa-solid fa-chevron-right sidebar-arrow"></i>
            </a>
            <ul class="sidebar-submenu">
              <li>
                <a href="messages.php" class="sidebar-link <?php echo $currentAdminPage === 'messages.php' ? 'active' : ''; ?>" <?php echo $currentAdminPage === 'messages.php' ? 'aria-current="page"' : ''; ?>>
                  <div class="sidebar-link-content">
                    <i class="fa-solid fa-comments"></i>
                    <span>All Channel</span>
                  </div>
                </a>
              </li>
            </ul>
          </li>
          <?php endif; ?>

          <?php if (admin_has_permission('admin_only')): ?>
          <!-- Org Settings (Single Link) -->
          <li class="sidebar-item">
            <a href="org-settings.php" class="sidebar-link <?php echo $currentAdminPage === 'org-settings.php' ? 'active' : ''; ?>" <?php echo $currentAdminPage === 'org-settings.php' ? 'aria-current="page"' : ''; ?>>
              <div class="sidebar-link-content">
                <i class="fa-solid fa-gear"></i>
                <span>Org Settings</span>
              </div>
            </a>
          </li>
          <?php endif; ?>
        </ul>

        <?php if (isset($adminSubscriptionState) && is_array($adminSubscriptionState)): ?>
          <?php
            $sidebarPlans = subscription_plans();
            $sidebarPlanName = $sidebarPlans[$adminSubscriptionState['plan']]['name'] ?? 'Plan';
            $sidebarDays = (int) $adminSubscriptionState['days_left'];
            $sidebarWarn = !$adminSubscriptionState['has_access'] || $sidebarDays <= 7;
            $sidebarTrialTotal = max(1, (int) ($sidebarPlans[$adminSubscriptionState['plan']]['trial_days'] ?? 30));
          ?>
          <a class="plan-card" href="billing.php" aria-label="Billing and plan">
            <span class="plan-card-row">
              <strong><?php echo htmlspecialchars($sidebarPlanName, ENT_QUOTES, 'UTF-8'); ?> plan</strong>
              <span class="plan-card-tag<?php echo $sidebarWarn ? ' is-warn' : ''; ?>"><?php echo htmlspecialchars($adminSubscriptionState['in_trial'] ? 'Trial' : ($adminSubscriptionState['has_access'] ? 'Active' : 'Expired'), ENT_QUOTES, 'UTF-8'); ?></span>
            </span>
            <span>
              <?php if (!$adminSubscriptionState['has_access']): ?>
                Renew to restore access
              <?php elseif ($adminSubscriptionState['in_trial']): ?>
                <?php echo $sidebarDays; ?> day<?php echo $sidebarDays === 1 ? '' : 's'; ?> of free trial left
              <?php else: ?>
                Renews in <?php echo $sidebarDays; ?> day<?php echo $sidebarDays === 1 ? '' : 's'; ?>
              <?php endif; ?>
            </span>
            <?php if ($adminSubscriptionState['in_trial']): ?>
              <span class="plan-card-bar"><i style="width: <?php echo max(4, min(100, (int) round(100 * $sidebarDays / $sidebarTrialTotal))); ?>%"></i></span>
            <?php endif; ?>
          </a>
        <?php endif; ?>
        <div class="sidebar-footer">
          <a href="logout.php" class="sidebar-link">
            <div class="sidebar-link-content">
              <i class="fa-solid fa-arrow-right-from-bracket"></i>
              <span>Logout</span>
            </div>
          </a>
        </div>
      </aside><script>
  // Highlight the current page in the sidebar (and open its group). Sub-pages map
  // to the list page they belong to. Works with clean URLs (/zones) and .php URLs.
  (function () {
    var sidebar = document.getElementById("adminSidebar");
    if (!sidebar) return;
    var parents = {
      "add-member": "member-directory", "edit-member": "member-directory",
      "add-title": "titles-hierarchy", "edit-title": "titles-hierarchy",
      "add-zone": "zones", "edit-zone": "zones", "edit-subzone": "zones",
      "add-suspension": "suspension",
      "add-admission": "admission-management", "admission-applicants-bulk-upload": "admission-management",
      "schedule-cbt": "cbt-applicants", "cbt-applicants-bulk-upload": "cbt-applicants",
      "add-cbt-exam": "cbt-questions", "add-cbt-question": "cbt-questions", "cbt-exam-preview": "cbt-questions", "cbt-bulk-upload": "cbt-questions",
      "cbt-result-detail": "cbt-results",
      "add-payment": "financial",
      "add-attendance": "attendance",
      "add-event": "events", "event-attendance": "events",
      "billing-callback": "billing"
    };
    var name = function (path) { return (path.split("/").pop() || "index").replace(/\.php$/i, ""); };
    var current = name(window.location.pathname);
    current = parents[current] || current;
    var links = sidebar.querySelectorAll(".sidebar-menu a[href]");
    for (var i = 0; i < links.length; i++) {
      var href = links[i].getAttribute("href");
      if (!href || href.charAt(0) === "#" || href.indexOf("javascript:") === 0) continue;
      if (name(links[i].pathname) !== current) continue;
      links[i].classList.add("active");
      links[i].setAttribute("aria-current", "page");
      var group = links[i].closest(".sidebar-item.dropdown");
      if (group) group.classList.add("open");
      break;
    }
  })();
</script>
