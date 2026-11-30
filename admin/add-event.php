<?php
require_once 'inc/auth.php';
require_once '../inc/db.php';

$orgId = (int) ($_SESSION['org_id'] ?? 0);
if ($orgId < 1) {
    admin_render_access_denied('Your account is not connected to an organization. Contact your administrator for help.');
}
$editEventId = null;
$editingEvent = null;
if (isset($_GET['id'])) {
    $editEventId = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    if (!$editEventId || $editEventId < 1) {
        http_response_code(400);
        exit('The event identifier is invalid.');
    }
    $editStmt = mysqli_prepare($conn, "SELECT id, title, event_type, event_date, event_time, venue, capacity, booking_fee, description FROM events WHERE id = ? AND org_id = ? AND status = 'scheduled' LIMIT 1");
    if (!$editStmt) {
        error_log('Event edit lookup could not be prepared: ' . mysqli_error($conn));
        http_response_code(500);
        exit('The event could not be loaded right now.');
    }
    mysqli_stmt_bind_param($editStmt, 'ii', $editEventId, $orgId);
    if (!mysqli_stmt_execute($editStmt)) {
        error_log('Event edit lookup failed: ' . mysqli_stmt_error($editStmt));
        mysqli_stmt_close($editStmt);
        http_response_code(500);
        exit('The event could not be loaded right now.');
    }
    $editResult = mysqli_stmt_get_result($editStmt);
    $editingEvent = $editResult ? mysqli_fetch_assoc($editResult) : null;
    mysqli_stmt_close($editStmt);
    if (!$editingEvent) {
        http_response_code(404);
        exit('This event is unavailable or has been cancelled.');
    }
}
$notice = $_SESSION['event_notice'] ?? null;
unset($_SESSION['event_notice']);
$eventFormValues = $_SESSION['event_form_values'] ?? [];
unset($_SESSION['event_form_values']);
if (!is_array($eventFormValues)) {
    $eventFormValues = [];
}
if (!$eventFormValues && $editingEvent) {
    foreach (['title', 'event_type', 'event_date', 'event_time', 'venue', 'capacity', 'description'] as $field) {
        $eventFormValues[$field] = (string) ($editingEvent[$field] ?? '');
    }
    $eventFormValues['booking_fee'] = number_format((float) $editingEvent['booking_fee'], 2, '.', '');
    $eventFormValues['payment_mode'] = (float) $editingEvent['booking_fee'] > 0 ? 'paystack' : 'free';
}
$eventFormValue = static function (string $key) use ($eventFormValues): string {
    $value = $eventFormValues[$key] ?? '';
    return is_string($value) ? $value : '';
};
if (empty($_SESSION['event_csrf'])) {
    $_SESSION['event_csrf'] = bin2hex(random_bytes(32));
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $editingEvent ? 'Edit Event' : 'Create Event'; ?> - Associa8</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <link rel="shortcut icon" href="../images/fav-logo.png" type="image/x-icon" />
    <link rel="stylesheet" href="../css/preloader.css" />
    <link rel="stylesheet" href="../css/dashboard.css?v=20261016-responsive-tables-1" />
    <link rel="stylesheet" href="../css/theme.css?v=20261130-1" />
  </head>
  <body class="admin-body">
    <?php include('inc/preloader.php'); ?>
    <div class="admin-layout">
      <?php include('inc/sidebar.php'); ?>
      <div class="sidebar-overlay" id="sidebarOverlay"></div>
      <main class="admin-main">
        <header class="admin-header">
          <div class="header-left">
            <button class="header-toggle-btn" id="sidebarToggle" type="button" aria-label="Toggle navigation"><i class="fa-solid fa-bars"></i></button>
            <h1 class="page-title"><?php echo $editingEvent ? 'Edit Event' : 'Create Event'; ?></h1>
          </div>
        </header>
        <div class="dashboard-content">
          <div class="page-action-header mb-4">
            <div>
              <h2 class="page-title-main"><?php echo $editingEvent ? 'Edit event details' : 'Create an event'; ?></h2>
              <p class="page-subtitle">Event details <?php admin_info_tip('Event dates and times are entered and shown to members as local event time.', 'Event time help'); ?></p>
            </div>
            <a href="events.php" class="btn-navy-outline"><i class="fa-solid fa-arrow-left"></i> Back to events</a>
          </div>
          <?php if (is_array($notice)): ?>
            <div data-app-modal-notice data-notice-type="<?php echo ($notice['type'] ?? '') === 'success' ? 'success' : 'error'; ?>" data-notice-title="<?php echo ($notice['type'] ?? '') === 'success' ? 'Event saved' : 'Event issue'; ?>" hidden>
              <?php echo htmlspecialchars((string) ($notice['text'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
            </div>
          <?php endif; ?>
          <section class="dashboard-card structure-form-card">
            <div class="structure-form-heading">
              <div class="structure-form-icon"><i class="fa-solid fa-calendar-plus"></i></div>
              <div><h3>Event information <?php admin_info_tip('Members can book until the event starts. If there is a seat limit, later bookings join the waitlist; when a booked seat opens, the next person is promoted.', 'Event booking help'); ?></h3></div>
            </div>
            <form action="proc-save-event.php" method="post" class="structure-form">
              <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['event_csrf'], ENT_QUOTES, 'UTF-8'); ?>" />
              <?php if ($editingEvent): ?><input type="hidden" name="event_id" value="<?php echo (int) $editingEvent['id']; ?>" /><?php endif; ?>
              <div class="form-row-2col">
                <div class="form-group">
                  <label for="title" class="form-label">Event name</label>
                  <input class="form-control" id="title" name="title" type="text" maxlength="200" required value="<?php echo htmlspecialchars($eventFormValue('title'), ENT_QUOTES, 'UTF-8'); ?>" />
                </div>
                <div class="form-group">
                  <label for="event_type" class="form-label">Event type</label>
                  <input class="form-control" id="event_type" name="event_type" type="text" maxlength="50" placeholder="Meeting, workshop, service..." value="<?php echo htmlspecialchars($eventFormValue('event_type'), ENT_QUOTES, 'UTF-8'); ?>" />
                </div>
              </div>
              <div class="form-row-2col">
                <div class="form-group">
                  <label for="event_date" class="form-label">Date</label>
                  <input class="form-control" id="event_date" name="event_date" type="date" min="<?php echo (new DateTimeImmutable('now', new DateTimeZone('Africa/Lagos')))->format('Y-m-d'); ?>" required value="<?php echo htmlspecialchars($eventFormValue('event_date'), ENT_QUOTES, 'UTF-8'); ?>" />
                </div>
                <div class="form-group">
                  <label for="event_time" class="form-label">Time (local time, optional)</label>
                  <input class="form-control" id="event_time" name="event_time" type="time" value="<?php echo htmlspecialchars($eventFormValue('event_time'), ENT_QUOTES, 'UTF-8'); ?>" />
                </div>
              </div>
              <div class="form-row-2col">
                <div class="form-group">
                  <label for="venue" class="form-label">Venue</label>
                  <input class="form-control" id="venue" name="venue" type="text" maxlength="255" value="<?php echo htmlspecialchars($eventFormValue('venue'), ENT_QUOTES, 'UTF-8'); ?>" />
                </div>
                <div class="form-group">
                  <label for="capacity" class="form-label">Seat limit (optional) <?php admin_info_tip('Leave this blank for unlimited seats. Enter a number to cap bookings and use a waitlist when full.', 'Seat limit help'); ?></label>
                  <input class="form-control" id="capacity" name="capacity" type="number" min="1" max="4294967295" step="1" placeholder="Leave blank for unlimited seats" value="<?php echo htmlspecialchars($eventFormValue('capacity'), ENT_QUOTES, 'UTF-8'); ?>" />
                </div>
              </div>
              <div class="form-row-2col">
                <div class="form-group">
                  <label for="payment_mode" class="form-label">Payment mode</label>
                  <select class="form-control" id="payment_mode" name="payment_mode" required>
                    <option value="free" <?php echo $eventFormValue('payment_mode') !== 'paystack' ? 'selected' : ''; ?>>Free</option>
                    <option value="paystack" <?php echo $eventFormValue('payment_mode') === 'paystack' ? 'selected' : ''; ?>>Paid online (Paystack)</option>
                  </select>
                </div>
                <div class="form-group" id="booking-fee-group">
                  <label for="booking_fee" class="form-label">Booking fee (NGN)</label>
                  <input class="form-control" id="booking_fee" name="booking_fee" type="number" min="0.01" step="0.01" placeholder="Enter the fee" value="<?php echo htmlspecialchars($eventFormValue('booking_fee'), ENT_QUOTES, 'UTF-8'); ?>" />
                </div>
              </div>
              <div class="form-group">
                <label for="description" class="form-label">Details (optional)</label>
                <textarea class="form-control" id="description" name="description" rows="5" maxlength="5000"><?php echo htmlspecialchars($eventFormValue('description'), ENT_QUOTES, 'UTF-8'); ?></textarea>
              </div>
              <div class="structure-form-actions">
                <a href="events.php" class="btn-action-dark-outline">Cancel</a>
                <button type="submit" class="btn-navy-filled"><i class="fa-solid fa-check"></i> <?php echo $editingEvent ? 'Save changes' : 'Save event'; ?></button>
              </div>
            </form>
          </section>
        </div>
        <?php include('inc/footer.php'); ?>
      </main>
    </div>
    <script src="../js/admin-sidebar.js?v=20261124-1"></script>
    <script src="../js/preloader.js?v=20261124-1"></script>
    <script>
      const paymentMode = document.getElementById("payment_mode");
      const bookingFeeGroup = document.getElementById("booking-fee-group");
      const bookingFee = document.getElementById("booking_fee");
      const updateBookingFee = () => {
        const isPaid = paymentMode.value === "paystack";
        bookingFeeGroup.hidden = !isPaid;
        bookingFee.required = isPaid;
        bookingFee.disabled = !isPaid;
        if (!isPaid) bookingFee.value = "";
      };
      paymentMode.addEventListener("change", updateBookingFee);
      updateBookingFee();
    </script>
    <style>
      .inline-form-message {
        margin-bottom: 1.25rem;
        padding: .85rem 1rem;
        border-radius: var(--radius-sm);
        font-weight: 700;
      }
      .inline-form-message.error {
        color: #991b1b;
        background: #fee2e2;
        border: 1px solid #fecaca;
      }
    </style>
  </body>
</html>
