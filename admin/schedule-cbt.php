<?php
require_once 'inc/auth.php';
require_once '../inc/db.php';
require_once '../inc/db-query.php';

$adminRole = $_SESSION['admin_role'] ?? 'admin';
$orgId = isset($_SESSION['org_id']) && $_SESSION['org_id'] !== null ? (int) $_SESSION['org_id'] : null;

if ($adminRole !== 'super_admin' && $orgId === null) {
  header('Location: cbt-applicants.php?status=error&msg=' . urlencode('Your account is not linked to an organization.'));
  exit;
}

$applicantsSql = "SELECT id, applicant_name, email, application_number FROM admissions WHERE status = 'under_review'";
$applicantsSqlParams = [];
$examsSql = "SELECT e.id, e.title, e.duration_minutes, e.pass_mark FROM cbt_exams e WHERE e.status = 'active' AND EXISTS (SELECT 1 FROM cbt_questions q WHERE q.exam_id = e.id) AND NOT EXISTS (SELECT 1 FROM cbt_questions q WHERE q.exam_id = e.id AND (q.question_text = '' OR q.option_a = '' OR q.option_b = '' OR q.option_c = '' OR q.option_d = '' OR q.correct_option NOT IN ('A','B','C','D','E') OR (q.correct_option = 'E' AND q.option_e = '')))";
$examsSqlParams = [];
if ($adminRole !== 'super_admin') {
    $applicantsSql .= ' AND org_id = ?';
    $applicantsSqlParams[] = (int) $orgId;
    $examsSql .= ' AND org_id = ?';
    $examsSqlParams[] = (int) $orgId;
}
$applicantsSql .= ' ORDER BY applied_at DESC';
$examsSql .= ' ORDER BY title';

$applicantsResult = db_query($conn, $applicantsSql, $applicantsSqlParams);
$examsResult = db_query($conn, $examsSql, $examsSqlParams);
if (!$applicantsResult || !$examsResult) {
    error_log('CBT scheduling page query failed: ' . mysqli_error($conn));
    http_response_code(500);
    exit('CBT scheduling data is temporarily unavailable.');
}
$applicants = [];
$exams = [];

while ($applicant = mysqli_fetch_assoc($applicantsResult)) {
    $applicants[] = $applicant;
}
while ($exam = mysqli_fetch_assoc($examsResult)) {
    $exams[] = $exam;
}

$scheduleTimezone = new DateTimeZone('Africa/Lagos');
$scheduleMinimum = (new DateTimeImmutable('now', $scheduleTimezone))->format('Y-m-d\TH:i');
$status = $_GET['status'] ?? '';
$message = $_GET['msg'] ?? '';
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Schedule CBT - Associa8</title>
    <link rel="shortcut icon" href="../images/fav-logo.png" type="image/x-icon" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="stylesheet" href="../css/preloader.css" />
    <link rel="stylesheet" href="../css/dashboard.css?v=20261016-responsive-tables-1" />
    <link rel="stylesheet" href="../css/theme.css?v=20261124-1" />
  </head>
  <body class="admin-body">
    <?php include('inc/preloader.php'); ?>
    <div class="admin-layout">
      <?php include('inc/sidebar.php'); ?>
      <div class="sidebar-overlay" id="sidebarOverlay"></div>
      <main class="admin-main">
        <header class="admin-header">
          <div class="header-left">
            <button class="header-toggle-btn" id="sidebarToggle" type="button"><i class="fa-solid fa-bars"></i></button>
            <h1 class="page-title">Schedule CBT</h1>
          </div>
        </header>
        <div class="dashboard-content">
          <div class="page-action-header mb-4">
            <div>
              <h2 class="page-title-main">Schedule applicant assessment</h2>
              <p class="page-subtitle">Assign an exam and schedule it <?php admin_info_tip('The applicant cannot request a code before the scheduled time. Their 36-hour response window starts then; the exam timer starts when they enter the code. Times use Africa/Lagos.', 'Assessment scheduling help'); ?></p>
            </div>
            <a href="cbt-applicants.php" class="btn-outline-primary"><i class="fa-solid fa-arrow-left"></i> Applicants</a>
          </div>

          <section class="dashboard-card structure-form-card">
            <?php if (!$applicants): ?>
              <p class="zone-empty-state">There are no applicants currently under review.</p>
            <?php elseif (!$exams): ?>
              <p class="zone-empty-state">Create and activate an exam before scheduling an applicant.</p>
            <?php else: ?>
              <form action="proc-schedule-cbt.php" method="POST" class="structure-form">
                <div class="form-group">
                  <label class="form-label" for="admissionId">Applicant</label>
                  <select class="form-select" id="admissionId" name="admission_id" required>
                    <option value="">Select applicant</option>
                    <?php foreach ($applicants as $applicant): ?>
                      <option value="<?php echo (int) $applicant['id']; ?>">
                        <?php echo htmlspecialchars($applicant['applicant_name'] . ' - ' . $applicant['application_number'] . ' (' . $applicant['email'] . ')'); ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="form-group">
                  <label class="form-label" for="examId">Active exam</label>
                  <select class="form-select" id="examId" name="exam_id" required>
                    <option value="">Select exam</option>
                    <?php foreach ($exams as $exam): ?>
                      <option value="<?php echo (int) $exam['id']; ?>">
                        <?php echo htmlspecialchars($exam['title'] . ' - ' . $exam['duration_minutes'] . ' minutes, pass mark ' . $exam['pass_mark'] . '%'); ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="form-group">
                  <label class="form-label" for="scheduledAt">Scheduled time</label>
                  <input class="form-control" type="datetime-local" id="scheduledAt" name="scheduled_at" min="<?php echo htmlspecialchars($scheduleMinimum, ENT_QUOTES, 'UTF-8'); ?>" required />
                </div>
                <div class="structure-form-actions">
                  <a href="cbt-applicants.php" class="btn-action-dark-outline">Cancel</a>
                  <button class="btn-navy-filled" type="submit"><i class="fa-solid fa-calendar-check"></i> Schedule and notify</button>
                </div>
              </form>
            <?php endif; ?>
          </section>
        </div>
        <?php include('inc/footer.php'); ?>
      </main>
    </div>
    <script src="../js/admin-sidebar.js?v=20261124-1"></script>
    <script src="../js/preloader.js?v=20261124-1"></script>
    <script>
      window.addEventListener("DOMContentLoaded", () => {
        const params = new URLSearchParams(window.location.search);
        const status = params.get("status");
        if (!status || !window.AppModal) return;

        const success = status === "success";
        window.AppModal.open({
          type: success ? "success" : "error",
          heading: success ? "CBT scheduled" : "CBT not scheduled",
          body: params.get("msg") || "Please try again.",
          detail: success
            ? "The applicant was assigned an exam and notified."
            : "No CBT schedule was saved.",
        });
        window.history.replaceState({}, document.title, window.location.pathname);
      });
    </script>
  </body>
</html>
