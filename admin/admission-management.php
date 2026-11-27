<?php
require_once "inc/auth.php";
require_once "../inc/db.php";
require_once "../inc/db-query.php";

$adminRole = $_SESSION['admin_role'] ?? 'admin';
$orgId = isset($_SESSION['org_id']) && $_SESSION['org_id'] !== null ? (int) $_SESSION['org_id'] : null;
$noticeStatus = (string) ($_GET['status'] ?? '');
$noticeMessage = (string) ($_GET['msg'] ?? '');
if (empty($_SESSION['admission_status_csrf'])) {
  $_SESSION['admission_status_csrf'] = bin2hex(random_bytes(32));
}

$admissionStatsSql = "SELECT status, COUNT(*) AS total FROM admissions";
$admissionStatsSqlParams = [];
if ($adminRole !== 'super_admin' && $orgId !== null) {
  $admissionStatsSql .= " WHERE org_id = ?";
  $admissionStatsSqlParams[] = (int) $orgId;
}
$admissionStatsSql .= " GROUP BY status";
$admissionStatsResult = db_query($conn, $admissionStatsSql, $admissionStatsSqlParams);
$admissionStats = ['pending' => 0, 'under_review' => 0, 'approved' => 0, 'rejected' => 0];

if ($admissionStatsResult) { 
  while ($stat = mysqli_fetch_assoc($admissionStatsResult)) { 
    $admissionStats[$stat['status']] = (int) $stat['total']; 
  } 
}

$admissionsSql = "SELECT a.id, a.org_id, a.application_number, a.applicant_name, a.email, a.guarantor_name, a.guarantor_relationship, a.status, a.applied_at, r.score, r.status AS result_status FROM admissions a LEFT JOIN cbt_results r ON r.admission_id = a.id AND r.org_id = a.org_id";
$admissionsSqlParams = [];
if ($adminRole !== 'super_admin' && $orgId !== null) {
  $admissionsSql .= " WHERE a.org_id = ?";
  $admissionsSqlParams[] = (int) $orgId;
}
$admissionsSql .= " ORDER BY applied_at DESC";
$admissionsResult = db_query($conn, $admissionsSql, $admissionsSqlParams);

$admissions = [];
if ($admissionsResult) { 
  while ($admission = mysqli_fetch_assoc($admissionsResult)) {
    $admissions[] = $admission; 
  } 
}

$activeExamsSql = "SELECT e.id, e.title, e.duration_minutes, e.pass_mark FROM cbt_exams e WHERE e.status = 'active' AND EXISTS (SELECT 1 FROM cbt_questions q WHERE q.exam_id = e.id) AND NOT EXISTS (SELECT 1 FROM cbt_questions q WHERE q.exam_id = e.id AND (q.question_text = '' OR q.option_a = '' OR q.option_b = '' OR q.option_c = '' OR q.option_d = '' OR q.correct_option NOT IN ('A','B','C','D','E') OR (q.correct_option = 'E' AND q.option_e = '')) )";
$activeExamsSqlParams = [];
if ($adminRole !== 'super_admin' && $orgId !== null) {
  $activeExamsSql .= ' AND e.org_id = ?';
  $activeExamsSqlParams[] = (int) $orgId;
}
$activeExamsSql .= ' ORDER BY e.title';
$activeExamsResult = db_query($conn, $activeExamsSql, $activeExamsSqlParams);
$activeExams = [];
if ($activeExamsResult) {
  while ($exam = mysqli_fetch_assoc($activeExamsResult)) {
    $activeExams[] = $exam;
  }
}

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admission Management - Associa8</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap"
      rel="stylesheet"
    />

    <!-- Font Awesome Icons -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    />

    <!-- Favicon -->
    <link
      rel="shortcut icon"
      href="../images/fav-logo.png"
      type="image/x-icon"
    />

    <!-- Admin Dashboard CSS -->
    <link rel="stylesheet" href="../css/preloader.css" />
    <link rel="stylesheet" href="../css/dashboard.css?v=20261127-admission-actions-1" />
    <link rel="stylesheet" href="../css/theme.css?v=20261124-1" />
    <style>
      .admission-actions .dropdown-field {
        padding: 0.5rem 0.6rem 0.35rem;
        border-bottom: 1px solid var(--border-color, #e2e8f0);
      }
      .admission-actions .dropdown-label {
        display: block;
        margin-bottom: 0.35rem;
        color: var(--text-muted, #64748b);
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
      }
      .admission-actions .dropdown-select {
        width: 100%;
        min-height: 2.25rem;
        padding: 0.45rem 2.1rem 0.45rem 0.7rem;
        border: 1px solid #dbe3ef;
        border-radius: 6px;
        background: #f8fafc;
        color: #334155;
        font-size: 0.78rem;
        font-weight: 600;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: linear-gradient(45deg, transparent 50%, #64748b 50%), linear-gradient(135deg, #64748b 50%, transparent 50%);
        background-position: calc(100% - 16px) calc(50% - 2px), calc(100% - 11px) calc(50% - 2px);
        background-size: 5px 5px, 5px 5px;
        background-repeat: no-repeat;
      }
      .admission-actions .dropdown-select:focus {
        outline: 2px solid rgba(37, 99, 235, 0.16);
        border-color: #93c5fd;
        background-color: #fff;
      }
      .admission-actions .dropdown-menu {
        min-width: 220px;
      }
    </style>
  </head>
  <body class="admin-body">
    <!-- Preloader -->
    <?php include('inc/preloader.php') ?>

    <div class="admin-layout">
      <!-- SIDEBAR NAVIGATION -->
      <?php include('inc/sidebar.php') ?>

      <!-- Mobile sidebar backdrop: tap it to close the sidebar -->
      <div class="sidebar-overlay" id="sidebarOverlay"></div>

      <!-- MAIN CONTENT AREA -->
      <main class="admin-main">
        <!-- Top Navigation Header -->
        <header class="admin-header">
          <div class="header-left">
            <button class="header-toggle-btn" id="sidebarToggle">
              <i class="fa-solid fa-bars"></i>
            </button>
            <h1 class="page-title">Admission Management</h1>
          </div>

          <div class="header-right">
            <div class="header-search" style="border-right: 1px solid #e2e8f0; padding-right: 12px;">
              <i class="fa-solid fa-magnifying-glass header-search-icon"></i>
              <input type="text" placeholder="Search this page…" aria-label="Search this page" />
            </div>

            <button class="notification-btn" aria-label="Notifications">
              <i class="fa-solid fa-bell"></i>
              <span class="notification-badge"></span>
            </button>

            <div class="admin-user-profile">
              <div class="avatar-badge">SA</div>
              <div class="user-info">
                <span class="user-name">Super Admin</span>
                <span class="user-role">Full Access</span>
              </div>
            </div>
          </div>
        </header>

        <!-- Dashboard Body Content -->
        <div class="dashboard-content">
          <?php if ($noticeMessage !== ''): ?>
            <div class="dashboard-card" role="<?php echo $noticeStatus === 'error' ? 'alert' : 'status'; ?>" style="margin-bottom: 1rem; color: <?php echo $noticeStatus === 'error' ? '#b91c1c' : '#166534'; ?>;">
              <?php echo htmlspecialchars($noticeMessage, ENT_QUOTES, 'UTF-8'); ?>
            </div>
          <?php endif; ?>
          <!-- Page Main Action Header -->
          <div class="page-action-header mb-4">
            <div>
              <h2 class="page-title-main">Admission Management</h2>
              <p class="page-subtitle">Schedules, Applications, CBT, Sponsors & Onboarding</p>
            </div>
            <div class="page-action-buttons">
              <a href="add-admission.php" class="btn-outline-primary">
                <i class="fa-solid fa-user-plus"></i>
                <span>New Application</span>
              </a>
              <a href="admission-applicants-bulk-upload.php" class="btn-outline-primary">
                <i class="fa-solid fa-upload"></i>
                <span>Bulk Upload</span>
              </a>
            </div>
          </div>

          <!-- Summary Stat Cards Grid -->
          <section class="stats-grid mb-4">
            <div class="suspension-stat-card">
              <div class="suspension-stat-value"><?php echo $admissionStats['pending'] + $admissionStats['under_review']; ?></div>
              <div class="suspension-stat-label">Application Review</div>
            </div>
            <div class="suspension-stat-card">
              <div class="suspension-stat-value"><?php echo $admissionStats['under_review']; ?></div>
              <div class="suspension-stat-label">CBT Review</div>
            </div>
            <div class="suspension-stat-card">
              <div class="suspension-stat-value"><?php echo $admissionStats['pending']; ?></div>
              <div class="suspension-stat-label">Onboarding</div>
            </div>
            <div class="suspension-stat-card">
              <div class="suspension-stat-value text-primary"><?php echo $admissionStats['approved']; ?></div>
              <div class="suspension-stat-label">Approved</div>
            </div>
          </section>
          <!-- Data Table Card -->
          <div class="table-responsive-card admission-table-card">
            <table class="admin-table">
              <thead>
                <tr>
                  <th>Applicant</th>
                  <th>Guarantor</th>
                  <th>Stage</th>
                  <th>Date</th>
                  <th>CBT Score</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                <?php if ($admissions): ?>
                  <?php foreach ($admissions as $admission): ?>
                    <?php $statusClass = $admission['status'] === 'approved' ? 'status-active' : ($admission['status'] === 'rejected' ? 'status-inactive' : 'status-under-review'); ?>
                    <tr>
                      <td>
                        <div class="member-cell">
                          <div class="member-avatar">
                            <?php echo htmlspecialchars(strtoupper(substr($admission['applicant_name'], 0, 2))); ?>
                          </div>
                          <div class="member-info">
                            <span class="member-name"><?php echo htmlspecialchars($admission['applicant_name']); ?></span>
                            <span class="member-email"><?php echo htmlspecialchars($admission['email']); ?></span>
                          </div>
                        </div>
                      </td>
                      <td>
                        <div class="member-info">
                          <span class="member-name"><?php echo htmlspecialchars($admission['guarantor_name'] ?: 'Not provided'); ?></span>
                          <span class="member-email"><?php echo htmlspecialchars($admission['guarantor_relationship'] ?: ''); ?></span>
                        </div>
                      </td>
                      <td>
                        <span class="badge-pill <?php echo $statusClass; ?>">
                          <?php echo ucwords(str_replace('_', ' ', $admission['status'])); ?>
                        </span>
                      </td>
                      <td><?php echo htmlspecialchars($admission['applied_at']); ?></td>
                      <td>
                        <?php if ($admission['score'] !== null): ?>
                          <span class="badge-pill <?php echo $admission['result_status'] === 'passed' ? 'status-active' : 'status-inactive'; ?>"><?php echo (int) $admission['score']; ?>% <?php echo ucfirst($admission['result_status']); ?></span>
                        <?php else: ?>
                          <span class="badge-pill dues-arrears">Pending</span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <?php if (in_array($admission['status'], ['pending', 'under_review', 'cbt_completed'], true)): ?>
                          <div class="dropdown admission-actions">
                            <button class="btn-action-trigger" type="button" aria-label="Admission actions" aria-expanded="false">
                              <i class="fa-solid fa-ellipsis"></i>
                            </button>
                            <div class="dropdown-menu">
                              <?php if ($admission['status'] === 'pending'): ?>
                                <form action="proc-update-admission-status.php" method="POST" data-app-modal-confirm="Move this applicant into CBT review and assign the selected exam?" data-confirm-title="Move applicant to CBT review">
                                  <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['admission_status_csrf'], ENT_QUOTES, 'UTF-8'); ?>" />
                                  <input type="hidden" name="admission_id" value="<?php echo (int) $admission['id']; ?>" />
                                  <input type="hidden" name="status" value="under_review" />
                                  <div class="dropdown-field">
                                    <span class="dropdown-label">Assign exam</span>
                                    <select id="exam-select-<?php echo (int) $admission['id']; ?>" name="exam_id" class="dropdown-select" required>
                                      <option value="">Choose exam</option>
                                      <?php foreach ($activeExams as $exam): ?>
                                        <option value="<?php echo (int) $exam['id']; ?>"><?php echo htmlspecialchars($exam['title'] . ' (' . $exam['duration_minutes'] . ' mins)', ENT_QUOTES, 'UTF-8'); ?></option>
                                      <?php endforeach; ?>
                                    </select>
                                  </div>
                                  <button class="dropdown-item" type="submit"><i class="fa-solid fa-forward"></i> Move to CBT</button>
                                </form>
                                <form class="admission-approval-form" action="proc-update-admission-status.php" method="POST" data-app-modal-confirm="Approve this applicant without a CBT and create a member account?" data-confirm-title="Approve without CBT">
                                  <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['admission_status_csrf'], ENT_QUOTES, 'UTF-8'); ?>" />
                                  <input type="hidden" name="admission_id" value="<?php echo (int) $admission['id']; ?>" />
                                  <input type="hidden" name="status" value="approved" />
                                  <button class="dropdown-item" type="submit"><i class="fa-solid fa-user-check"></i> Approve without CBT</button>
                                </form>
                              <?php else: ?>
                                <form class="admission-approval-form" action="proc-update-admission-status.php" method="POST" data-app-modal-confirm="Approve this applicant and create a member account?" data-confirm-title="Approve applicant">
                                  <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['admission_status_csrf'], ENT_QUOTES, 'UTF-8'); ?>" />
                                  <input type="hidden" name="admission_id" value="<?php echo (int) $admission['id']; ?>" />
                                  <input type="hidden" name="status" value="approved" />
                                  <button class="dropdown-item" type="submit"><i class="fa-solid fa-check"></i> Approve</button>
                                </form>
                                <form action="proc-update-admission-status.php" method="POST" data-app-modal-confirm="" data-confirm-title="Reject applicant?">
                                  <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['admission_status_csrf'], ENT_QUOTES, 'UTF-8'); ?>" />
                                  <input type="hidden" name="admission_id" value="<?php echo (int) $admission['id']; ?>" />
                                  <input type="hidden" name="status" value="rejected" />
                                  <button class="dropdown-item danger-item" type="submit"><i class="fa-solid fa-xmark"></i> Reject</button>
                                </form>
                              <?php endif; ?>
                            </div>
                          </div>
                        <?php else: ?>
                          <span class="badge-pill <?php echo $statusClass; ?>">Final</span>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                <!-- Row 1 -->
                <tr>
                  <td>
                    <div class="member-cell">
                      <div class="member-avatar">CO</div>
                      <div class="member-info">
                        <span class="member-name">Chukwuemeka Obi</span>
                        <span class="member-email">c.obi@gmail.com</span>
                      </div>
                    </div>
                  </td>
                  <td>Guarantor placeholder</td>
                  <td><span class="badge-pill type-reinstatement">CBT Schedule</span></td>
                  <td>20-05-2026</td>
                  <td><span class="badge-pill dues-arrears">Pending</span></td>
                  <td>
                    <button class="btn-action-trigger" aria-label="Options">
                      <i class="fa-solid fa-ellipsis"></i>
                    </button>
                  </td>
                </tr>
                <!-- Row 2 -->
                <tr>
                  <td>
                    <div class="member-cell">
                      <div class="member-avatar">CO</div>
                      <div class="member-info">
                        <span class="member-name">Chukwuemeka Obi</span>
                        <span class="member-email">c.obi@gmail.com</span>
                      </div>
                    </div>
                  </td>
                  <td>Guarantor placeholder</td>
                  <td><span class="badge-pill type-suspension">Onboarding</span></td>
                  <td>20-05-2026</td>
                  <td><span class="badge-pill dues-current">78%</span></td>
                  <td>
                    <button class="btn-action-trigger" aria-label="Options">
                      <i class="fa-solid fa-ellipsis"></i>
                    </button>
                  </td>
                </tr>

                <!-- Row 3 -->
                <tr>
                  <td>
                    <div class="member-cell">
                      <div class="member-avatar">CO</div>
                      <div class="member-info">
                        <span class="member-name">Chukwuemeka Obi</span>
                        <span class="member-email">c.obi@gmail.com</span>
                      </div>
                    </div>
                  </td>
                  <td>Guarantor placeholder</td>
                  <td><span class="badge-pill status-under-review">Application Review</span></td>
                  <td>20-05-2026</td>
                  <td><span class="badge-pill dues-arrears">Pending</span></td>
                  <td>
                    <button class="btn-action-trigger" aria-label="Options">
                      <i class="fa-solid fa-ellipsis"></i>
                    </button>
                  </td>
                </tr>

                <!-- Row 4 -->
                <tr>
                  <td>
                    <div class="member-cell">
                      <div class="member-avatar">CO</div>
                      <div class="member-info">
                        <span class="member-name">Chukwuemeka Obi</span>
                        <span class="member-email">c.obi@gmail.com</span>
                      </div>
                    </div>
                  </td>
                  <td>Guarantor placeholder</td>
                  <td><span class="badge-pill status-active">Approved</span></td>
                  <td>20-05-2026</td>
                  <td><span class="badge-pill dues-current">85%</span></td>
                  <td>
                    <button class="btn-action-trigger" aria-label="Options">
                      <i class="fa-solid fa-ellipsis"></i>
                    </button>
                  </td>
                </tr>

                <!-- Row 5 -->
                <tr>
                  <td>
                    <div class="member-cell">
                      <div class="member-avatar">CO</div>
                      <div class="member-info">
                        <span class="member-name">Chukwuemeka Obi</span>
                        <span class="member-email">c.obi@gmail.com</span>
                      </div>
                    </div>
                  </td>
                  <td>Guarantor placeholder</td>
                  <td><span class="badge-pill status-inactive">Rejected</span></td>
                  <td>20-05-2026</td>
                  <td><span class="badge-pill status-inactive">2%</span></td>
                  <td>
                    <button class="btn-action-trigger" aria-label="Options">
                      <i class="fa-solid fa-ellipsis"></i>
                    </button>
                  </td>
                </tr>
                <?php endif; ?>
              </tbody>
            </table>

            <!-- Table Pagination Footer -->
            <div class="table-pagination-footer">
              <span>Showing 5 of 5</span>
              <div class="pagination-controls">
                <button class="page-btn">Prev</button>
                <button class="page-btn active">1</button>
                <button class="page-btn">Next</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <?php include('inc/footer.php')?>
      </main>
    </div>

    <!-- Interactive Scripts -->
    <script>
      window.addEventListener("DOMContentLoaded", () => {
        const params = new URLSearchParams(window.location.search);
        const status = params.get("status");
        if (!status || !window.AppModal) return;

        const success = status === "success";
        window.AppModal.open({
          type: success ? "success" : "error",
          heading: success ? "Admission status updated" : "Admission status not updated",
          body: params.get("msg") || "Please try again.",
          detail: success ? "" : "No admission status was changed.",
        });
        window.history.replaceState({}, document.title, window.location.pathname);
      });
    </script>
    <script>
      window.addEventListener("DOMContentLoaded", () => {
        const params = new URLSearchParams(window.location.search);
        if (!params.get("status") || !window.AppModal) return;
        const success = params.get("status") === "success";
        window.AppModal.open({
          type: success ? "success" : "error",
          heading: success ? "Admission saved" : "Admission not saved",
          body: params.get("msg") || (success ? "The application is now in the review queue." : "Please try again."),
          detail: success ? "The applicant can now move through the admission stages." : "No admission record was created.",
        });
        window.history.replaceState({}, document.title, window.location.pathname);
      });
    </script>
    <script>
      // 1. Sidebar Dropdown Accordion Toggle Logic
      document.querySelectorAll(".admission-actions").forEach((dropdown) => {
        const trigger = dropdown.querySelector(".btn-action-trigger");
        const menu = dropdown.querySelector(".dropdown-menu");

        menu.addEventListener("click", (event) => event.stopPropagation());

        trigger.addEventListener("click", (event) => {
          event.stopPropagation();
          document.querySelectorAll(".admission-actions.show").forEach((openDropdown) => {
            if (openDropdown !== dropdown) {
              openDropdown.classList.remove("show");
              openDropdown.querySelector(".btn-action-trigger").setAttribute("aria-expanded", "false");
            }
          });
          const isOpen = dropdown.classList.toggle("show");
          trigger.setAttribute("aria-expanded", String(isOpen));
        });
      });

      document.addEventListener("click", () => {
        document.querySelectorAll(".admission-actions.show").forEach((dropdown) => {
          dropdown.classList.remove("show");
          dropdown.querySelector(".btn-action-trigger").setAttribute("aria-expanded", "false");
        });
      });

      const dropdownItems = document.querySelectorAll(".sidebar-item.dropdown");

      dropdownItems.forEach((item) => {
        const link = item.querySelector(".sidebar-link");
        const submenu = item.querySelector(".sidebar-submenu");

        link.addEventListener("click", (e) => {
          e.preventDefault();
          const isOpen = item.classList.contains("open");

          dropdownItems.forEach((otherItem) => {
            if (otherItem !== item) {
              otherItem.classList.remove("open");
              const otherSub = otherItem.querySelector(".sidebar-submenu");
              if (otherSub) otherSub.style.maxHeight = null;
            }
          });

          if (!isOpen) {
            item.classList.add("open");
            submenu.style.maxHeight = submenu.scrollHeight + "px";
          } else {
            item.classList.remove("open");
            submenu.style.maxHeight = null;
          }
        });
      });

      // 2. Mobile Sidebar Toggle
      const sidebarEl = document.getElementById("adminSidebar");
      const sidebarOverlay = document.getElementById("sidebarOverlay");

      function openSidebar() {
        sidebarEl.classList.add("open");
        sidebarOverlay.classList.add("active");
      }

      function closeSidebar() {
        sidebarEl.classList.remove("open");
        sidebarOverlay.classList.remove("active");
      }

      document.getElementById("sidebarToggle").addEventListener("click", () => {
        sidebarEl.classList.contains("open") ? closeSidebar() : openSidebar();
      });

      sidebarOverlay.addEventListener("click", closeSidebar);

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
    <script src="../js/preloader.js?v=20261124-1"></script>
  </body>
</html>