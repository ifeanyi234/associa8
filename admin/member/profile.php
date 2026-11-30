<?php
require_once 'inc/auth.php';
require_once '../../inc/db.php';

$memberId = (int) $_SESSION['member_id'];
$memberOrgId = (int) $_SESSION['member_org_id'];
$memberQuery = mysqli_prepare($conn, 'SELECT m.*, t.title AS title_name FROM members m LEFT JOIN titles t ON t.id = m.title_id WHERE m.id = ? AND m.org_id = ? LIMIT 1');
if (!$memberQuery) {
  error_log('Member profile lookup could not be prepared: ' . mysqli_error($conn));
  http_response_code(500);
  exit('Your profile could not be loaded right now.');
}
mysqli_stmt_bind_param($memberQuery, 'ii', $memberId, $memberOrgId);
if (!mysqli_stmt_execute($memberQuery)) {
  error_log('Member profile lookup failed: ' . mysqli_stmt_error($memberQuery));
  mysqli_stmt_close($memberQuery);
  http_response_code(500);
  exit('Your profile could not be loaded right now.');
}
$memberResult = mysqli_stmt_get_result($memberQuery);
$member = $memberResult ? mysqli_fetch_assoc($memberResult) : null;
mysqli_stmt_close($memberQuery);
if (!$member) {
  http_response_code(404);
  exit('Your member profile could not be found.');
}
$profileFields = ['first_name', 'last_name', 'email', 'phone', 'home_address', 'date_of_birth', 'occupation', 'state_of_origin', 'emergency_contact_name', 'profile_photo_path'];
$filledProfileFields = count(array_filter($profileFields, static fn (string $field): bool => !empty($member[$field])));
$profileCompletion = (int) round(($filledProfileFields / count($profileFields)) * 100);
$memberName = $member ? trim(($member['first_name'] ?? '') . ' ' . ($member['last_name'] ?? '')) : 'Member';
$memberCode = $member['member_code'] ?? 'N/A';
$fullAddress = trim(($member['home_address'] ?? '') ?: 'Address not available');
$memberStatus = ucfirst($member['status'] ?? 'active');
$profileStatus = $_GET['status'] ?? '';

$initials = '';
foreach (explode(' ', trim($memberName)) as $part) {
  $part = trim($part);
  if ($part !== '') {
    $initials .= strtoupper(substr($part, 0, 1));
  }
  if (strlen($initials) >= 2) {
    break;
  }
}
$memberInitials = $initials ?: 'M';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My Profile - Associa8</title>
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
    <link rel="stylesheet" href="../../css/dashboard.css?v=20261127-profile-actions-1" />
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
            <h1 class="page-title">My Profile</h1>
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
          <?php if ($profileStatus === 'photo-error'): ?>
            <div class="member-profile-notice member-profile-notice-error" role="alert">We could not update your profile photo. Choose a JPEG, PNG, or WebP image under 3 MB and try again.</div>
          <?php elseif ($profileStatus === 'duplicate'): ?>
            <div class="member-profile-notice member-profile-notice-error" role="alert">That email address is already being used by another member.</div>
          <?php elseif ($profileStatus === 'invalid'): ?>
            <div class="member-profile-notice member-profile-notice-error" role="alert">Some information was missing or invalid. Please review the form and try again.</div>
          <?php elseif ($profileStatus === 'error'): ?>
            <div class="member-profile-notice member-profile-notice-error" role="alert">We could not save your changes. Please try again.</div>
          <?php endif; ?>
          <section class="profile-grid">
            <!-- Photo Card -->
            <div class="profile-photo-card">
              <div class="profile-photo-placeholder">
                <?php if (!empty($member['profile_photo_path'])): ?>
                  <img src="<?php echo htmlspecialchars((string) $member['profile_photo_path'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($memberName, ENT_QUOTES, 'UTF-8'); ?> profile photo" />
                <?php else: ?>
                  <i class="fa-solid fa-user"></i>
                <?php endif; ?>
              </div>
              <div class="profile-photo-name"><?php echo htmlspecialchars($memberName); ?></div>
              <div class="profile-photo-id">ID - <?php echo htmlspecialchars($memberCode); ?></div>
              <a class="btn-summary-action" href="edit-profile.php#profile-photo">Upload Photo</a>
            </div>

            <!-- Personal Information Card -->
            <div class="info-card">
              <div class="info-card-header">
                <div class="stat-card-icon" style="margin-bottom: 0;">
                  <i class="fa-solid fa-file-lines"></i>
                </div>
                <span class="info-card-title">Personal Information</span>
              </div>

              <div class="info-row-grid">
                <div class="info-row">
                  <i class="fa-solid fa-user"></i>
                  <div>
                    <div class="info-row-label">Full Name</div>
                    <div class="info-row-value"><?php echo htmlspecialchars($memberName); ?></div>
                  </div>
                </div>
                <div class="info-row">
                  <i class="fa-regular fa-envelope"></i>
                  <div>
                    <div class="info-row-label">Email</div>
                    <div class="info-row-value"><?php echo htmlspecialchars($member['email'] ?? 'Not provided'); ?></div>
                  </div>
                </div>
                <div class="info-row">
                  <i class="fa-solid fa-phone"></i>
                  <div>
                    <div class="info-row-label">Phone Number</div>
                    <div class="info-row-value"><?php echo htmlspecialchars($member['phone'] ?? 'Not provided'); ?></div>
                  </div>
                </div>
                <div class="info-row">
                  <i class="fa-solid fa-location-dot"></i>
                  <div>
                    <div class="info-row-label">Address</div>
                    <div class="info-row-value"><?php echo htmlspecialchars($fullAddress); ?></div>
                  </div>
                </div>
                <div class="info-row">
                  <i class="fa-regular fa-calendar"></i>
                  <div>
                    <div class="info-row-label">Date Of Birth</div>
                    <div class="info-row-value"><?php echo htmlspecialchars(($member['date_of_birth'] ?? 'Not provided') !== 'Not provided' ? date('F j, Y', strtotime($member['date_of_birth'])) : 'Not provided'); ?></div>
                  </div>
                </div>
                <div class="info-row">
                  <i class="fa-solid fa-user-tie"></i>
                  <div>
                    <div class="info-row-label">Occupation</div>
                    <div class="info-row-value"><?php echo htmlspecialchars($member['occupation'] ?? 'Not provided'); ?></div>
                  </div>
                </div>
              </div>

              <a class="btn-summary-action" href="edit-profile.php" style="width: fit-content; padding-left: 1.5rem; padding-right: 1.5rem;">Edit Information</a>
            </div>

            <!-- Membership Card -->
            <div class="info-card">
              <div class="info-card-header">
                <div class="stat-card-icon" style="margin-bottom: 0; background-color: var(--text-primary);">
                  <i class="fa-solid fa-shield-halved"></i>
                </div>
                <span class="info-card-title">Membership</span>
              </div>

              <div class="detail-list">
                <div class="detail-list-row">
                  <span class="detail-list-label">Tier</span>
                  <span class="detail-list-value"><?php echo htmlspecialchars($member['title_name'] ?? $member['tier'] ?? 'Unassigned'); ?></span>
                </div>
                <div class="detail-list-row">
                  <span class="detail-list-label">Member Since</span>
                  <span class="detail-list-value"><?php echo htmlspecialchars($member['joined_date'] ? date('F Y', strtotime($member['joined_date'])) : 'Not provided'); ?></span>
                </div>
                <div class="detail-list-row">
                  <span class="detail-list-label">Valid Until</span>
                  <span class="detail-list-value"><?php echo htmlspecialchars($member['membership_valid_until'] ? date('F j, Y', strtotime($member['membership_valid_until'])) : 'Not set'); ?></span>
                </div>
                <div class="detail-list-row">
                  <span class="detail-list-label">Status</span>
                  <span class="detail-list-value link-blue"><?php echo htmlspecialchars($memberStatus); ?></span>
                </div>
              </div>
            </div>

            <!-- Profile Completion Checklist -->
            <div class="info-card">
              <div class="info-card-header" style="border-bottom: none; padding-bottom: 0; margin-bottom: 0.75rem;">
                <div class="stat-card-icon" style="margin-bottom: 0;">
                  <i class="fa-solid fa-file-lines"></i>
                </div>
                <span class="info-card-title" style="flex-grow: 1;">Profile Completion</span>
              </div>

              <div class="checklist-header-row">
                <span></span>
                <span class="checklist-percent"><?php echo $profileCompletion; ?>%</span>
              </div>
              <div class="checklist-progress-wrapper">
              <div class="checklist-progress-fill" style="width: <?php echo $profileCompletion; ?>%"></div>
              </div>

              <div class="checklist-row">
                <div class="checklist-row-left">
                  <span class="checklist-check checked"><i class="fa-solid fa-check"></i></span>
                  <span class="checklist-label">Full Name</span>
                </div>
                <span class="checklist-value"><?php echo htmlspecialchars($memberName ?: 'Not set'); ?></span>
              </div>

              <div class="checklist-row">
                <div class="checklist-row-left">
                  <span class="checklist-check checked"><i class="fa-solid fa-check"></i></span>
                  <span class="checklist-label">Email Address</span>
                </div>
                <span class="checklist-value"><?php echo htmlspecialchars($member['email'] ?? 'Not set'); ?></span>
              </div>

              <div class="checklist-row">
                <div class="checklist-row-left">
                  <span class="checklist-check <?php echo !empty($member['home_address']) ? 'checked' : ''; ?>"><?php echo !empty($member['home_address']) ? '<i class="fa-solid fa-check"></i>' : ''; ?></span>
                  <span class="checklist-label">Home Address</span>
                </div>
                <span class="checklist-value"><?php echo !empty($member['home_address']) ? htmlspecialchars($member['home_address']) : '<span class="required">Required</span>'; ?></span>
              </div>

              <div class="checklist-row">
                <div class="checklist-row-left">
                  <span class="checklist-check <?php echo !empty($member['phone']) ? 'checked' : ''; ?>"><?php echo !empty($member['phone']) ? '<i class="fa-solid fa-check"></i>' : ''; ?></span>
                  <span class="checklist-label">Phone number</span>
                </div>
                <span class="checklist-value"><?php echo !empty($member['phone']) ? htmlspecialchars($member['phone']) : '<span class="required">Required</span>'; ?></span>
              </div>

              <div class="checklist-row">
                <div class="checklist-row-left">
                  <span class="checklist-check <?php echo !empty($member['date_of_birth']) ? 'checked' : ''; ?>"><?php echo !empty($member['date_of_birth']) ? '<i class="fa-solid fa-check"></i>' : ''; ?></span>
                  <span class="checklist-label">Date Of Birth</span>
                </div>
                <span class="checklist-value"><?php echo !empty($member['date_of_birth']) ? htmlspecialchars(date('F j, Y', strtotime($member['date_of_birth']))) : '<span class="required">Required</span>'; ?></span>
              </div>

              <div class="checklist-row">
                <div class="checklist-row-left">
                  <span class="checklist-check <?php echo !empty($member['occupation']) ? 'checked' : ''; ?>"><?php echo !empty($member['occupation']) ? '<i class="fa-solid fa-check"></i>' : ''; ?></span>
                  <span class="checklist-label">Occupation</span>
                </div>
                <span class="checklist-value"><?php echo !empty($member['occupation']) ? htmlspecialchars($member['occupation']) : '<span class="required">Required</span>'; ?></span>
              </div>

              <div class="checklist-row">
                <div class="checklist-row-left">
                  <span class="checklist-check <?php echo !empty($member['state_of_origin']) ? 'checked' : ''; ?>"><?php echo !empty($member['state_of_origin']) ? '<i class="fa-solid fa-check"></i>' : ''; ?></span>
                  <span class="checklist-label">State Of Origin</span>
                </div>
                <span class="checklist-value"><?php echo !empty($member['state_of_origin']) ? htmlspecialchars($member['state_of_origin']) : '<span class="required">Required</span>'; ?></span>
              </div>

              <div class="checklist-row">
                <div class="checklist-row-left">
                  <span class="checklist-check <?php echo !empty($member['emergency_contact_name']) ? 'checked' : ''; ?>"><?php echo !empty($member['emergency_contact_name']) ? '<i class="fa-solid fa-check"></i>' : ''; ?></span>
                  <span class="checklist-label">Emergency Contact</span>
                </div>
                <span class="checklist-value"><?php echo !empty($member['emergency_contact_name']) ? htmlspecialchars($member['emergency_contact_name']) : '<span class="required">Required</span>'; ?></span>
              </div>

              <div class="checklist-row">
                <div class="checklist-row-left">
                  <span class="checklist-check <?php echo !empty($member['profile_photo_path']) ? 'checked' : ''; ?>"><?php echo !empty($member['profile_photo_path']) ? '<i class="fa-solid fa-check"></i>' : ''; ?></span>
                  <span class="checklist-label">Profile Photo</span>
                </div>
                <span class="checklist-value"><?php echo !empty($member['profile_photo_path']) ? 'Uploaded' : '<span class="required">Required</span>'; ?></span>
              </div>
            </div>
          </section>

        </div>

        <?php include('../inc/footer.php') ?>
      </main>
    </div>

    <script>
      window.addEventListener("DOMContentLoaded", () => {
        const status = new URLSearchParams(window.location.search).get("status");
        const messages = {
          success: {
            heading: "Profile updated",
            body: "Your profile information was updated successfully.",
          },
          "photo-success": {
            heading: "Profile photo updated",
            body: "Your profile photo was updated successfully.",
          },
        };
        if (!messages[status] || !window.AppModal) return;
        window.AppModal.open({
          type: "success",
          heading: messages[status].heading,
          body: messages[status].body,
        });
        window.history.replaceState({}, document.title, window.location.pathname);
      });
    </script>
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