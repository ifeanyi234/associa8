<?php
require_once 'inc/auth.php';
require_once '../../inc/db.php';
require_once '../../inc/db-query.php';
require_once __DIR__ . '/inc/annual-dues.php';

$memberId = (int) $_SESSION['member_id'];
$memberOrgId = (int) $_SESSION['member_org_id'];
$memberQuery = mysqli_prepare($conn, 'SELECT * FROM members WHERE id = ? AND org_id = ? LIMIT 1');
if (!$memberQuery) {
  error_log('Member dashboard profile lookup could not be prepared: ' . mysqli_error($conn));
  http_response_code(500);
  exit('Your dashboard could not be loaded right now.');
}
mysqli_stmt_bind_param($memberQuery, 'ii', $memberId, $memberOrgId);
if (!mysqli_stmt_execute($memberQuery)) {
  error_log('Member dashboard profile lookup failed: ' . mysqli_stmt_error($memberQuery));
  mysqli_stmt_close($memberQuery);
  http_response_code(500);
  exit('Your dashboard could not be loaded right now.');
}
$memberResult = mysqli_stmt_get_result($memberQuery);
$member = $memberResult ? mysqli_fetch_assoc($memberResult) : null;
mysqli_stmt_close($memberQuery);
if (!$member) {
  http_response_code(404);
  exit('Your member profile could not be found.');
}
$memberName = $member ? trim(($member['first_name'] ?? '') . ' ' . ($member['last_name'] ?? '')) : 'Member';
$memberCode = $member['member_code'] ?? 'N/A';
$memberStatus = ucfirst($member['status'] ?? 'Active');

$profileFields = ['first_name', 'last_name', 'email', 'phone', 'home_address', 'date_of_birth', 'occupation', 'state_of_origin', 'emergency_contact_name', 'profile_photo_path'];
$filledFields = 0;
foreach ($profileFields as $field) {
  if (!empty($member[$field] ?? null)) {
    $filledFields++;
  }
}
$profileCompletion = count($profileFields) > 0 ? (int) round(($filledFields / count($profileFields)) * 100) : 0;

$memberOrgId = isset($_SESSION['member_org_id']) ? (int) $_SESSION['member_org_id'] : 0;
$documentsCount = 0;
$dashboardZoneId = isset($_SESSION['member_zone_id']) ? (int) $_SESSION['member_zone_id'] : 0;
$dashboardSubzoneId = isset($_SESSION['member_subzone_id']) ? (int) $_SESSION['member_subzone_id'] : 0;
// Match the visibility rules used by the member Documents page.
$documentsCountResult = db_query(
  $conn,
  "SELECT COUNT(*) AS total FROM documents d WHERE d.org_id = ? AND ((d.zone_id IS NULL AND d.subzone_id IS NULL) OR d.zone_id = ? OR d.subzone_id = ?)",
  [$memberOrgId, $dashboardZoneId, $dashboardSubzoneId]
);
if ($documentsCountResult) {
  $documentsCountRow = mysqli_fetch_assoc($documentsCountResult);
  $documentsCount = (int) ($documentsCountRow['total'] ?? 0);
}

$annualDues = member_load_annual_dues($conn, $memberId, $memberOrgId);
if ($annualDues === null) {
  http_response_code(500);
  exit('Your annual dues could not be loaded right now.');
}
$outstandingDues = $annualDues['outstanding'];

$nextEventQuery = db_query($conn, "SELECT MIN(event_date) AS next_date, COUNT(*) AS total FROM events WHERE org_id = ? AND event_date >= CURDATE()", [$memberOrgId]);
$nextEventDate = null;
$upcomingEventCount = 0;
if ($nextEventQuery) {
  $nextEventRow = mysqli_fetch_assoc($nextEventQuery);
  $upcomingEventCount = (int) ($nextEventRow['total'] ?? 0);
  $nextEventDate = $nextEventRow['next_date'] ?? null;
}

$notifications = [];
$notificationsResult = db_query($conn, "SELECT id, title, message, is_read, created_at FROM notifications WHERE member_id = ? ORDER BY created_at DESC LIMIT 4", [$memberId]);
if ($notificationsResult) {
  while ($notification = mysqli_fetch_assoc($notificationsResult)) {
    $notifications[] = $notification;
  }
}

$recentPayments = [];
$recentPaymentsStmt = mysqli_prepare(
  $conn,
  'SELECT ft.amount, ft.type, ft.status, COALESCE(ft.paid_at, ft.created_at) AS activity_at
   FROM finance_transactions ft
   INNER JOIN members m ON m.id = ft.member_id AND m.org_id = ?
   WHERE ft.member_id = ?
   ORDER BY COALESCE(ft.paid_at, ft.created_at) DESC, ft.id DESC
   LIMIT 5'
);
if (!$recentPaymentsStmt) {
  error_log('Member dashboard payment history query could not be prepared: ' . mysqli_error($conn));
  http_response_code(500);
  exit('Your dashboard could not be loaded right now.');
}
mysqli_stmt_bind_param($recentPaymentsStmt, 'ii', $memberOrgId, $memberId);
if (!mysqli_stmt_execute($recentPaymentsStmt)) {
  error_log('Member dashboard payment history query failed: ' . mysqli_stmt_error($recentPaymentsStmt));
  mysqli_stmt_close($recentPaymentsStmt);
  http_response_code(500);
  exit('Your dashboard could not be loaded right now.');
}
$recentPaymentsResult = mysqli_stmt_get_result($recentPaymentsStmt);
if (!$recentPaymentsResult) {
  error_log('Member dashboard payment history result could not be read: ' . mysqli_stmt_error($recentPaymentsStmt));
  mysqli_stmt_close($recentPaymentsStmt);
  http_response_code(500);
  exit('Your dashboard could not be loaded right now.');
}
while ($payment = mysqli_fetch_assoc($recentPaymentsResult)) {
  $recentPayments[] = $payment;
}
mysqli_stmt_close($recentPaymentsStmt);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My Dashboard - Associa8</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    />
    <link
      rel="shortcut icon"
      href="../../images/fav-logo.png"
      type="image/x-icon"
    />
    <link rel="stylesheet" href="../../css/preloader.css" />
    <link rel="stylesheet" href="../../css/dashboard.css?v=20261016-annual-zone-dues-1" />
    <link rel="stylesheet" href="../../css/theme.css?v=20261130-1" />
  </head>
  <body class="admin-body">
    <?php include('../inc/preloader.php') ?>
    <div class="admin-layout">
      <!-- ==========================================
         MEMBER SIDEBAR NAVIGATION
         ========================================== -->
      <?php include('inc/sidebar.php') ?>

      <!-- Mobile sidebar backdrop: tap it to close the sidebar -->
      <div class="sidebar-overlay" id="sidebarOverlay"></div>

      <!-- MAIN CONTENT AREA -->
      <main class="admin-main">
        <header class="admin-header">
          <div class="header-left">
            <button class="header-toggle-btn" id="sidebarToggle">
              <i class="fa-solid fa-bars"></i>
            </button>
            <h1 class="page-title">My Dashboard</h1>
          </div>

          <div class="header-right">
            <div class="header-search">
              <i class="fa-solid fa-magnifying-glass header-search-icon"></i>
              <input type="text" placeholder="Search this page…" aria-label="Search this page" />
            </div>

            <button class="notification-btn" aria-label="Notifications">
              <i class="fa-solid fa-bell"></i>
              <span class="notification-badge"></span>
            </button>

            <div class="admin-user-profile">
              <div class="avatar-badge member-avatar" aria-label="<?php echo htmlspecialchars($memberAvatarLabel, ENT_QUOTES, 'UTF-8'); ?>">
                <?php if ($memberPhotoPath !== ''): ?>
                  <img src="<?php echo htmlspecialchars($memberPhotoPath, ENT_QUOTES, 'UTF-8'); ?>" alt="" />
                <?php else: ?>
                  <?php echo htmlspecialchars($memberInitials); ?>
                <?php endif; ?>
              </div>
              <span class="badge-pill status-active" style="margin-left: -0.5rem;"><?php echo htmlspecialchars($memberStatus); ?></span>
            </div>
          </div>
        </header>

        <div class="dashboard-content">
          <!-- Welcome Banner -->
          <section class="welcome-banner">
            <h2 class="welcome-title">Good morning, <?php echo htmlspecialchars($memberName); ?> 👋</h2>
            <p class="welcome-subtitle">
              Here’s what’s happening in your organisation today.
            </p>

            <div class="banner-actions">
              <a href="profile.php" style="text-decoration: none;" class="btn-banner-ghost">
                <i class="fa-solid fa-user"></i> Profile
              </a>
              <a href="attendance.php" style="text-decoration: none;" class="btn-banner-ghost">
                <i class="fa-solid fa-user-check"></i> Attendance
              </a>
              <a href="messages.php" style="text-decoration: none;" class="btn-banner-ghost">
                <i class="fa-regular fa-comment"></i> Messages
              </a>
            </div>
          </section>

          <!-- Summary Cards -->
          <section class="summary-cards-grid">
            <div class="summary-card">
              <div class="summary-card-header">
                <span class="summary-card-title">Profile Completion</span>
                <div class="summary-icon-circle">
                  <i class="fa-solid fa-user"></i>
                </div>
              </div>
              <div class="summary-value"><?php echo $profileCompletion; ?>%</div>
              <div class="summary-sublabel"><?php echo $filledFields; ?> of <?php echo count($profileFields); ?> profile fields filled</div>
              <div class="summary-progress-row">
                <div class="progress-bar-wrapper">
                  <div class="progress-bar-fill" style="width: <?php echo $profileCompletion; ?>%"></div>
                </div>
                <span class="summary-progress-percent"><?php echo $profileCompletion; ?>%</span>
              </div>
            </div>

            <div class="summary-card">
              <div class="summary-card-header">
                <span class="summary-card-title">Outstanding Dues</span>
                <div class="summary-icon-circle">
                  <i class="fa-solid fa-circle-info"></i>
                </div>
              </div>
              <div class="summary-value">&#8358;<?php echo number_format($outstandingDues, 2); ?></div>
              <div class="summary-sublabel"><?php echo $annualDues['total_due'] > 0 ? '&#8358;' . number_format($annualDues['paid'], 2) . ' paid of &#8358;' . number_format($annualDues['total_due'], 2) . ' annual dues in ' . htmlspecialchars($annualDues['year'], ENT_QUOTES, 'UTF-8') : 'No annual dues set for your zone or sub-zone'; ?></div>
              <button class="btn-summary-action" onclick="window.location.href='payment.php'">Pay dues</button>
            </div>

            <div class="summary-card">
              <div class="summary-card-header">
                <span class="summary-card-title">Upcoming Events</span>
                <div class="summary-icon-circle">
                  <i class="fa-regular fa-calendar"></i>
                </div>
              </div>
              <div class="summary-value" style="font-size: 1.1rem;"><?php echo $upcomingEventCount; ?> event(s)</div>
              <div class="summary-sublabel"><?php echo $nextEventDate ? date('D, d M Y', strtotime($nextEventDate)) : 'No upcoming events'; ?></div>
              <button class="btn-summary-action" onclick="window.location.href='events.php'">View details</button>
            </div>
          </section>

          <!-- Notifications & Recent Activities -->
          <section class="dashboard-lists-grid">
            <!-- Notifications -->
            <div class="list-card-dark">
              <div class="list-card-dark-header">
                <div class="list-card-dark-header-left">
                  <span class="list-card-dark-header-icon">
                    <i class="fa-solid fa-bell"></i>
                  </span>
                  Notification
                </div>
              </div>
              <div class="list-card-body">
                <?php if ($notifications): ?>
                  <?php foreach ($notifications as $notification): ?>
                    <div class="list-card-row">
                      <div class="list-card-row-left">
                        <div class="list-card-row-icon">
                          <i class="fa-solid fa-bell"></i>
                        </div>
                        <div>
                          <div class="list-card-row-title"><?php echo htmlspecialchars($notification['title']); ?></div>
                          <div class="list-card-row-desc"><?php echo htmlspecialchars($notification['message']); ?></div>
                        </div>
                      </div>
                      <span class="list-card-row-time"><?php echo htmlspecialchars(date('D, d M Y', strtotime($notification['created_at']))); ?></span>
                    </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <div class="list-card-row">
                    <div class="list-card-row-left">
                      <div class="list-card-row-icon">
                        <i class="fa-solid fa-bell"></i>
                      </div>
                      <div>
                        <div class="list-card-row-title">No notifications</div>
                        <div class="list-card-row-desc">You do not have any updates yet.</div>
                      </div>
                    </div>
                  </div>
                <?php endif; ?>
              </div>
              <a href="messages.php" class="list-card-footer-btn">View All Notifications</a>
            </div>

            <!-- Recent Payments -->
            <div class="list-card-dark">
              <div class="list-card-dark-header">
                <div class="list-card-dark-header-left">
                  <span class="list-card-dark-header-icon">
                    <i class="fa-regular fa-credit-card"></i>
                  </span>
                  Recent Payments
                </div>
              </div>
              <div class="list-card-body">
                <?php if ($recentPayments): ?>
                  <?php foreach ($recentPayments as $payment): ?>
                    <div class="list-card-row">
                      <div class="list-card-row-left">
                        <div class="list-card-row-icon">
                          <i class="fa-regular fa-credit-card"></i>
                        </div>
                        <div>
                          <div class="list-card-row-title"><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', (string) $payment['type'])), ENT_QUOTES, 'UTF-8'); ?> · <?php echo htmlspecialchars(ucfirst((string) $payment['status']), ENT_QUOTES, 'UTF-8'); ?></div>
                          <div class="list-card-row-desc">&#8358;<?php echo number_format((float) $payment['amount'], 2); ?></div>
                        </div>
                      </div>
                      <span class="list-card-row-time"><?php echo htmlspecialchars(date('M j, g:i a', strtotime((string) $payment['activity_at'])), ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <div class="list-card-row">
                    <div class="list-card-row-left">
                      <div class="list-card-row-icon">
                        <i class="fa-regular fa-credit-card"></i>
                      </div>
                      <div>
                        <div class="list-card-row-title">No payments yet</div>
                        <div class="list-card-row-desc">Your payment activity will appear here.</div>
                      </div>
                    </div>
                  </div>
                <?php endif; ?>
              </div>
              <a href="payment.php" class="list-card-footer-btn">View Full History</a>
            </div>
          </section>
        </div>

        <?php include('../inc/footer.php') ?>
      </main>
    </div>

    <script>
      const sidebarEl = document.getElementById("adminSidebar");
      const sidebarOverlay = document.getElementById("sidebarOverlay");
      const sidebarToggle = document.getElementById("sidebarToggle");
      const sidebarCloseBtn = document.getElementById("sidebarCloseBtn");

      function openSidebar() {
        sidebarEl.classList.add("open");
        if (sidebarOverlay) sidebarOverlay.classList.add("active");
      }

      function closeSidebar() {
        sidebarEl.classList.remove("open");
        if (sidebarOverlay) sidebarOverlay.classList.remove("active");
      }

      if (sidebarToggle) {
        sidebarToggle.addEventListener("click", () => {
          sidebarEl.classList.contains("open") ? closeSidebar() : openSidebar();
        });
      }

      if (sidebarCloseBtn) {
        sidebarCloseBtn.addEventListener("click", closeSidebar);
      }

      if (sidebarOverlay) {
        sidebarOverlay.addEventListener("click", closeSidebar);
      }

      document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") closeSidebar();
      });

      sidebarEl.querySelectorAll(".sidebar-link").forEach((link) => {
        const parentItem = link.closest(".sidebar-item");
        const isDropdownToggle = parentItem && parentItem.classList.contains("dropdown") && link === parentItem.querySelector(":scope > .sidebar-link");
        if (!isDropdownToggle) {
          link.addEventListener("click", closeSidebar);
        }
      });
    </script>
    <script src="../../js/preloader.js?v=20261124-1"></script>
  </body>
</html>