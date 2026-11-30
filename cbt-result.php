<?php
session_start();
require_once __DIR__ . '/inc/db.php';

$resultId = (int) ($_SESSION['applicant_result_id'] ?? 0);
if ($resultId < 1) {
    header('Location: cbt-code.php?status=error&msg=' . urlencode('Your assessment result is no longer available in this session.'));
    exit;
}

$statement = mysqli_prepare($conn, 'SELECT r.score, r.status, r.taken_at, a.applicant_name, a.phone, e.title AS exam_title, e.pass_mark FROM cbt_results r INNER JOIN admissions a ON a.id = r.admission_id AND a.org_id = r.org_id INNER JOIN cbt_exams e ON e.id = r.exam_id AND e.org_id = r.org_id WHERE r.id = ? AND r.admission_id IS NOT NULL LIMIT 1');
if (!$statement) {
    header('Location: cbt-code.php?status=error&msg=' . urlencode('The result service is unavailable.'));
    exit;
}
mysqli_stmt_bind_param($statement, 'i', $resultId);
mysqli_stmt_execute($statement);
$resultSet = mysqli_stmt_get_result($statement);
$result = $resultSet ? mysqli_fetch_assoc($resultSet) : null;
if (!$result) {
    header('Location: cbt-code.php?status=error&msg=' . urlencode('The assessment result could not be found.'));
    exit;
}
unset($_SESSION['applicant_result_id']);
?>
<?php
$passed = ($result['status'] ?? '') === 'passed';
$takenAt = '';
if (!empty($result['taken_at'])) {
    try {
        $takenAt = (new DateTimeImmutable((string) $result['taken_at'], new DateTimeZone('UTC')))
            ->setTimezone(new DateTimeZone('Africa/Lagos'))->format('j M Y, g:i a');
    } catch (Exception $exception) {
        $takenAt = '';
    }
}
?>
<!doctype html>
<html lang="en" class="no-js">
  <head>
    <?php $pageTitle = 'Assessment result — Associa8'; include __DIR__ . '/inc/site-head.php'; ?>
  </head>
  <body class="site">
    <header class="exam-top">
      <a href="index.php" aria-label="Associa8 home"><img src="images/brand-logo-white.png" alt="Associa8" /></a>
    </header>
    <main class="exam-page" id="main">
      <section class="exam-card" aria-labelledby="resultHeading">
        <div class="exam-steps"><b>Step 3</b><span>of 3 · Result</span></div>
        <div class="exam-icon" aria-hidden="true" style="<?php echo $passed ? 'background:#e8f5ee;color:#1b8a54' : 'background:#fbeceb;color:#c0392b'; ?>">
          <iconify-icon icon="<?php echo $passed ? 'ph:seal-check-duotone' : 'ph:warning-circle-duotone'; ?>"></iconify-icon>
        </div>
        <h1 id="resultHeading">Assessment complete</h1>
        <p><?php echo htmlspecialchars($result['applicant_name']); ?>, here is your result for <strong><?php echo htmlspecialchars($result['exam_title']); ?></strong>.</p>
        <div class="result-score"><?php echo (int) $result['score']; ?>%</div>
        <span class="result-status <?php echo $passed ? 'passed' : 'failed'; ?>"><?php echo htmlspecialchars(ucfirst((string) $result['status'])); ?></span>
        <div class="result-meta">
          <div><small>Pass mark</small><strong><?php echo (int) $result['pass_mark']; ?>%</strong></div>
          <div><small>Submitted</small><strong><?php echo htmlspecialchars($takenAt !== '' ? $takenAt : '—'); ?></strong></div>
        </div>
        <p>The admissions team will review your application and contact you about the next step. You can close this page.</p>
      </section>
    </main>
  </body>
</html>
