<?php $currentMemberPage = basename((string) ($_SERVER['SCRIPT_NAME'] ?? '')); ?>
<aside class="admin-sidebar" id="adminSidebar">
        <button class="sidebar-toggle-btn" id="sidebarCloseBtn" type="button" aria-label="Close sidebar">
          <i class="fa-solid fa-xmark"></i>
        </button>
        <?php
          if (!isset($_SESSION['member_org_name']) && isset($conn) && isset($_SESSION['member_org_id'])) {
              require_once __DIR__ . '/../../../inc/db-query.php';
              $tenantRow = db_fetch_one($conn, 'SELECT name, type FROM `org-info` WHERE id = ? LIMIT 1', [(int) $_SESSION['member_org_id']]);
              $_SESSION['member_org_name'] = trim((string) ($tenantRow['name'] ?? ''));
              $_SESSION['member_org_type'] = trim((string) ($tenantRow['type'] ?? ''));
          }
          $tenantName = ($_SESSION['member_org_name'] ?? '') ?: 'Your organisation';
          $tenantTypes = require __DIR__ . '/../../../inc/org-types.php';
          $tenantTypeKey = (string) ($_SESSION['member_org_type'] ?? '');
          $tenantType = $tenantTypes[$tenantTypeKey][0] ?? 'Member';
          $tenantWords = preg_split('/\s+/', $tenantName) ?: [];
          $tenantInitials = strtoupper(substr($tenantWords[0] ?? 'A', 0, 1) . substr($tenantWords[1] ?? '', 0, 1));
        ?>
        <div class="sidebar-brand">
          <a href="dashboard.php" aria-label="Associa8 dashboard"><img src="../../images/brand-logo-white.png" alt="Associa8" class="sidebar-brand-logo" /></a>
          <div class="tenant-card" title="<?php echo htmlspecialchars($tenantName, ENT_QUOTES, 'UTF-8'); ?>">
            <span class="tenant-mark" aria-hidden="true"><?php echo htmlspecialchars($tenantInitials, ENT_QUOTES, 'UTF-8'); ?></span>
            <span class="tenant-text">
              <strong><?php echo htmlspecialchars($tenantName, ENT_QUOTES, 'UTF-8'); ?></strong>
              <small><?php echo htmlspecialchars($tenantType, ENT_QUOTES, 'UTF-8'); ?> · Member portal</small>
            </span>
          </div>
        </div>
        <ul class="sidebar-menu">
          <li class="sidebar-item">
            <a href="dashboard.php" class="sidebar-link <?php echo $currentMemberPage === 'dashboard.php' ? 'active' : ''; ?>" <?php echo $currentMemberPage === 'dashboard.php' ? 'aria-current="page"' : ''; ?>>
              <span class="sidebar-link-content">
                <i class="fa-solid fa-cube"></i> Dashboard
              </span>
            </a>
          </li>
          <li class="sidebar-item">
            <a href="profile.php" class="sidebar-link <?php echo $currentMemberPage === 'profile.php' ? 'active' : ''; ?>" <?php echo $currentMemberPage === 'profile.php' ? 'aria-current="page"' : ''; ?>>
              <span class="sidebar-link-content">
                <i class="fa-solid fa-user"></i> Profile
              </span>
            </a>
          </li>
          <li class="sidebar-item">
            <a href="attendance.php" class="sidebar-link <?php echo $currentMemberPage === 'attendance.php' ? 'active' : ''; ?>" <?php echo $currentMemberPage === 'attendance.php' ? 'aria-current="page"' : ''; ?>>
              <span class="sidebar-link-content">
                <i class="fa-solid fa-user-check"></i> Attendance
              </span>
            </a>
          </li>
          <li class="sidebar-item">
            <a href="payment.php" class="sidebar-link <?php echo $currentMemberPage === 'payment.php' ? 'active' : ''; ?>" <?php echo $currentMemberPage === 'payment.php' ? 'aria-current="page"' : ''; ?>>
              <span class="sidebar-link-content">
                <i class="fa-solid fa-money-bill-wave"></i> Payment
              </span>
            </a>
          </li>
          <li class="sidebar-item">
            <a href="events.php" class="sidebar-link <?php echo $currentMemberPage === 'events.php' ? 'active' : ''; ?>" <?php echo $currentMemberPage === 'events.php' ? 'aria-current="page"' : ''; ?>>
              <span class="sidebar-link-content">
                <i class="fa-regular fa-calendar"></i> Events
              </span>
            </a>
          </li>
          <li class="sidebar-item">
            <a href="messages.php" class="sidebar-link <?php echo $currentMemberPage === 'messages.php' ? 'active' : ''; ?>" <?php echo $currentMemberPage === 'messages.php' ? 'aria-current="page"' : ''; ?>>
              <span class="sidebar-link-content">
                <i class="fa-regular fa-comment"></i> Messages
              </span>
            </a>
          </li>
          <li class="sidebar-item">
            <a href="documents.php" class="sidebar-link <?php echo $currentMemberPage === 'documents.php' ? 'active' : ''; ?>" <?php echo $currentMemberPage === 'documents.php' ? 'aria-current="page"' : ''; ?>>
              <span class="sidebar-link-content">
                <i class="fa-regular fa-file-lines"></i> Document
              </span>
            </a>
          </li>
          <li class="sidebar-item">
            <a href="settings.php" class="sidebar-link <?php echo $currentMemberPage === 'settings.php' ? 'active' : ''; ?>" <?php echo $currentMemberPage === 'settings.php' ? 'aria-current="page"' : ''; ?>>
              <span class="sidebar-link-content">
                <i class="fa-solid fa-gear"></i> Settings
              </span>
            </a>
          </li>
        </ul>
        <div class="sidebar-footer">
          <a href="../../logout.php" class="sidebar-link">
            <span class="sidebar-link-content">
              <i class="fa-solid fa-right-from-bracket"></i> Logout
            </span>
          </a>
        </div>
      </aside>
