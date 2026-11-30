<?php
session_start();
require_once __DIR__ . '/inc/db.php';

$admissionId = (int) ($_SESSION['applicant_admission_id'] ?? 0);
$examId = (int) ($_SESSION['applicant_exam_id'] ?? 0);
$orgId = (int) ($_SESSION['applicant_org_id'] ?? 0);
if ($admissionId < 1 || $examId < 1 || $orgId < 1) {
    header('Location: cbt-code.php?status=error&msg=' . urlencode('Enter your CBT access code before starting the assessment.'));
    exit;
}

$statement = mysqli_prepare($conn, "SELECT a.id, a.org_id, a.status, a.exam_expires_at, e.id AS exam_id, e.title, e.duration_minutes FROM admissions a INNER JOIN cbt_exams e ON e.id = a.cbt_exam_id AND e.org_id = a.org_id WHERE a.id = ? AND a.org_id = ? AND e.id = ? AND a.cbt_attempt_started_at IS NOT NULL AND a.status = 'under_review' LIMIT 1");
if (!$statement) {
    header('Location: cbt-code.php?status=error&msg=' . urlencode('The assessment service is unavailable.'));
    exit;
}
mysqli_stmt_bind_param($statement, 'iii', $admissionId, $orgId, $examId);
if (!mysqli_stmt_execute($statement)) {
    error_log('CBT assessment lookup failed: ' . mysqli_stmt_error($statement));
    header('Location: cbt-code.php?status=error&msg=' . urlencode('The assessment service is unavailable.'));
    exit;
}
$result = mysqli_stmt_get_result($statement);
$assessment = $result ? mysqli_fetch_assoc($result) : null;
$assessmentExpiresAt = $assessment ? strtotime($assessment['exam_expires_at'] . ' UTC') : 0;
if (!$assessment || empty($assessment['exam_expires_at']) || $assessmentExpiresAt <= time()) {
    header('Location: cbt-code.php?status=error&msg=' . urlencode('This assessment is no longer available.'));
    exit;
}

$questionStatement = mysqli_prepare($conn, 'SELECT id, question_text, option_a, option_b, option_c, option_d, option_e, image_path FROM cbt_questions WHERE exam_id = ? ORDER BY id');
if (!$questionStatement) {
    error_log('CBT assessment question prepare failed: ' . mysqli_error($conn));
    header('Location: cbt-code.php?status=error&msg=' . urlencode('The assessment questions are unavailable.'));
    exit;
}
mysqli_stmt_bind_param($questionStatement, 'i', $examId);
if (!mysqli_stmt_execute($questionStatement)) {
    error_log('CBT assessment question lookup failed: ' . mysqli_stmt_error($questionStatement));
    header('Location: cbt-code.php?status=error&msg=' . urlencode('The assessment questions are unavailable.'));
    exit;
}
$questionResult = mysqli_stmt_get_result($questionStatement);
$questions = [];
if ($questionResult) {
    while ($question = mysqli_fetch_assoc($questionResult)) {
        $questions[] = $question;
    }
}
if (!$questions) {
    header('Location: cbt-code.php?status=error&msg=' . urlencode('This exam has no questions yet. Contact the administrator.'));
    exit;
}

$questionsById = [];
$expectedQuestionIds = [];
foreach ($questions as $question) {
    $questionId = (int) $question['id'];
    $questionsById[$questionId] = $question;
    $expectedQuestionIds[] = $questionId;
}
$orderKey = $admissionId . ':' . $examId;
$savedOrder = $_SESSION['applicant_question_orders'][$orderKey] ?? [];
$savedOrder = is_array($savedOrder) ? $savedOrder : [];
$savedQuestionIds = is_array($savedOrder['question_ids'] ?? null)
    ? array_map('intval', $savedOrder['question_ids'])
    : [];
$sortedSavedQuestionIds = $savedQuestionIds;
$sortedExpectedQuestionIds = $expectedQuestionIds;
sort($sortedSavedQuestionIds);
sort($sortedExpectedQuestionIds);
$orderIsValid = count($savedQuestionIds) === count($expectedQuestionIds)
    && $sortedSavedQuestionIds === $sortedExpectedQuestionIds
    && is_array($savedOrder['option_orders'] ?? null);

if ($orderIsValid) {
    foreach ($expectedQuestionIds as $questionId) {
        $availableOptions = [];
        foreach (['A' => 'option_a', 'B' => 'option_b', 'C' => 'option_c', 'D' => 'option_d', 'E' => 'option_e'] as $option => $column) {
            if ($questionsById[$questionId][$column] !== null && $questionsById[$questionId][$column] !== '') {
                $availableOptions[] = $option;
            }
        }
        $savedOptions = $savedOrder['option_orders'][$questionId] ?? null;
        if (!is_array($savedOptions)
            || count($savedOptions) !== count($availableOptions)
            || count(array_filter($savedOptions, 'is_string')) !== count($savedOptions)
            || count(array_unique($savedOptions)) !== count($availableOptions)
            || array_diff($savedOptions, $availableOptions)
            || array_diff($availableOptions, $savedOptions)) {
            $orderIsValid = false;
            break;
        }
    }
}

if (!$orderIsValid) {
    $questionIds = $expectedQuestionIds;
    shuffle($questionIds);
    $optionOrders = [];
    foreach ($expectedQuestionIds as $questionId) {
        $options = [];
        foreach (['A' => 'option_a', 'B' => 'option_b', 'C' => 'option_c', 'D' => 'option_d', 'E' => 'option_e'] as $option => $column) {
            if ($questionsById[$questionId][$column] !== null && $questionsById[$questionId][$column] !== '') {
                $options[] = $option;
            }
        }
        shuffle($options);
        $optionOrders[$questionId] = $options;
    }
    $_SESSION['applicant_question_orders'][$orderKey] = [
        'question_ids' => $questionIds,
        'option_orders' => $optionOrders,
    ];
    $savedOrder = $_SESSION['applicant_question_orders'][$orderKey];
}

$questions = [];
foreach ($savedOrder['question_ids'] as $questionId) {
    $question = $questionsById[(int) $questionId];
    $question['option_order'] = $savedOrder['option_orders'][(int) $questionId];
    $questions[] = $question;
}
?>
<!doctype html>
<html lang="en" class="no-js">
  <head>
    <?php $pageTitle = ($assessment['title'] ?? 'Assessment') . ' — Associa8'; include __DIR__ . '/inc/site-head.php'; ?>
  </head>
  <body class="site">
    <header class="exam-top">
      <img src="images/brand-logo-white.png" alt="Associa8" />
      <span class="btn btn-ghost-dark btn-sm" style="pointer-events:none"><iconify-icon icon="ph:lock-key-bold"></iconify-icon> Secure assessment</span>
    </header>
    <main class="assessment-page">
      <div class="assessment-shell">
        <header class="assessment-header">
          <div>
            <p>Entrance assessment</p>
            <h1><?php echo htmlspecialchars($assessment['title']); ?></h1>
          </div>
          <div class="countdown" id="countdown" aria-live="polite">--:--</div>
        </header>
        <form action="proc-submit-cbt.php" method="POST" id="assessmentForm">
          <div class="quiz-progress" id="quizProgress" aria-live="polite"></div>
          <?php foreach ($questions as $index => $question): ?>
            <section class="question-card<?php echo $index === 0 ? ' is-active' : ''; ?>" data-question-index="<?php echo $index; ?>">
              <h2><?php echo ($index + 1) . '. ' . htmlspecialchars($question['question_text']); ?></h2>
              <?php if (!empty($question['image_path'])): ?>
                <img src="<?php echo 'admin/' . htmlspecialchars($question['image_path'], ENT_QUOTES, 'UTF-8'); ?>" alt="Question image" style="display:block;max-width:100%;height:auto;margin:0 0 1rem;" />
              <?php endif; ?>
              <?php foreach ($question['option_order'] as $option): ?>
                <?php $column = 'option_' . strtolower($option); ?>
                <?php if ($question[$column] !== null && $question[$column] !== ''): ?>
                  <label class="answer-option">
                    <input type="radio" name="answers[<?php echo (int) $question['id']; ?>]" value="<?php echo $option; ?>" />
                    <span><?php echo htmlspecialchars($question[$column]); ?></span>
                  </label>
                <?php endif; ?>
              <?php endforeach; ?>
            </section>
          <?php endforeach; ?>
          <div class="quiz-navigation">
            <button class="btn btn-ghost" type="button" id="previousQuestion">Previous</button>
            <button class="btn btn-ink" type="button" id="nextQuestion">Next</button>
            <button class="btn btn-brass submit-assessment" type="submit" id="submitAssessment">Submit assessment</button>
          </div>
        </form>
      </div>
    </main>
    <script>
      const expiryTimestamp = <?php echo $assessmentExpiresAt; ?> * 1000;
      const countdown = document.getElementById("countdown");
      const form = document.getElementById("assessmentForm");
      const questionCards = [...document.querySelectorAll(".question-card")];
      const progress = document.getElementById("quizProgress");
      const previousButton = document.getElementById("previousQuestion");
      const nextButton = document.getElementById("nextQuestion");
      const submitButton = document.getElementById("submitAssessment");
      const questionStorageKey = "associa8-cbt-question-<?php echo (int) $admissionId; ?>";
      const answersStorageKey = "associa8-cbt-answers-<?php echo (int) $admissionId; ?>";
      let savedAnswers = {};
      try {
        savedAnswers = JSON.parse(localStorage.getItem(answersStorageKey) || "{}");
      } catch (error) {
        savedAnswers = {};
      }
      let currentQuestion = Number.parseInt(localStorage.getItem(questionStorageKey) || "0", 10);
      if (!Number.isInteger(currentQuestion)) currentQuestion = 0;
      let submitted = false;
      let confirmedSubmission = false;
      document.querySelectorAll('input[type="radio"][name^="answers["]').forEach((input) => {
        const answerId = input.name.match(/answers\[(\d+)\]/)?.[1];
        if (answerId && savedAnswers[answerId] === input.value) input.checked = true;
        input.addEventListener("change", () => {
          if (!answerId) return;
          savedAnswers[answerId] = input.value;
          localStorage.setItem(answersStorageKey, JSON.stringify(savedAnswers));
        });
      });
      function showQuestion(index) {
        currentQuestion = Math.max(0, Math.min(index, questionCards.length - 1));
        localStorage.setItem(questionStorageKey, String(currentQuestion));
        questionCards.forEach((card, cardIndex) => card.classList.toggle("is-active", cardIndex === currentQuestion));
        progress.textContent = `Question ${currentQuestion + 1} of ${questionCards.length}`;
        previousButton.hidden = currentQuestion === 0;
        nextButton.hidden = currentQuestion === questionCards.length - 1;
        submitButton.hidden = currentQuestion !== questionCards.length - 1;
        window.scrollTo({ top: 0, behavior: "smooth" });
      }
      previousButton.addEventListener("click", () => showQuestion(currentQuestion - 1));
      nextButton.addEventListener("click", () => showQuestion(currentQuestion + 1));
      form.addEventListener("keydown", (event) => {
        if (event.key !== "Enter" || event.target.matches("textarea, button")) return;
        event.preventDefault();
        if (currentQuestion < questionCards.length - 1) {
          showQuestion(currentQuestion + 1);
        } else {
          form.requestSubmit(submitButton);
        }
      });

      document.addEventListener("contextmenu", (event) => event.preventDefault());
      document.addEventListener("copy", (event) => event.preventDefault());
      document.addEventListener("cut", (event) => event.preventDefault());
      document.addEventListener("dragstart", (event) => event.preventDefault());
      document.addEventListener("visibilitychange", () => {
        if (document.hidden && !submitted) {
          document.title = "Return to your assessment - Associa8";
          progress.textContent = "Please return to the assessment. Your time is still running.";
        } else if (!submitted) {
          document.title = <?php echo json_encode($assessment['title'] . ' - Associa8'); ?>;
          progress.textContent = `Question ${currentQuestion + 1} of ${questionCards.length}`;
        }
      });
      form.addEventListener("submit", (event) => {
        if (!submitted && !confirmedSubmission) {
          event.preventDefault();
          if (!window.AppModal) {
            console.error("Assessment confirmation dialog is unavailable.");
            return;
          }
          window.AppModal.open({
            type: "warning",
            heading: "Submit your assessment?",
            body: "You cannot change your answers after submitting.",
            detail: "Please review your answers before confirming.",
            confirm: true,
            trigger: event.submitter,
            onConfirm: () => {
              confirmedSubmission = true;
              try {
                form.requestSubmit(event.submitter || undefined);
              } finally {
                confirmedSubmission = false;
              }
            },
          });
          return;
        }
        submitted = true;
        localStorage.removeItem(questionStorageKey);
        localStorage.removeItem(answersStorageKey);
      });
      function updateCountdown() {
        const remaining = Math.max(0, Math.ceil((expiryTimestamp - Date.now()) / 1000));
        const hours = String(Math.floor(remaining / 3600)).padStart(2, "0");
        const minutes = String(Math.floor((remaining % 3600) / 60)).padStart(2, "0");
        const seconds = String(remaining % 60).padStart(2, "0");
        countdown.textContent = (remaining >= 3600 ? hours + ":" : "") + minutes + ":" + seconds;
        if (remaining === 0 && !submitted) {
          submitted = true;
          localStorage.removeItem(questionStorageKey);
          localStorage.removeItem(answersStorageKey);
          form.submit();
        }
      }
      showQuestion(currentQuestion);
      updateCountdown();
      setInterval(updateCountdown, 1000);
    </script>
    <div class="app-modal app-modal-info" id="appModal" aria-hidden="true">
      <div class="app-modal-backdrop" data-modal-close></div>
      <div class="app-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="appModalTitle" tabindex="-1">
        <button class="app-modal-close" type="button" data-modal-close aria-label="Close dialog">
          &times;
        </button>
        <div class="app-modal-icon" aria-hidden="true"></div>
        <h2 class="app-modal-title" id="appModalTitle"></h2>
        <p class="app-modal-message"></p>
        <p class="app-modal-details" hidden></p>
        <div class="app-modal-actions">
          <button class="app-modal-button app-modal-cancel" type="button" data-modal-close>Review answers</button>
          <button class="app-modal-button app-modal-confirm" type="button" data-modal-confirm-action hidden>Submit assessment</button>
        </div>
      </div>
    </div>
    <script src="/associa8/js/modal.js?v=20261009-1"></script>
  </body>
</html>
