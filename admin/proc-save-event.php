<?php
require_once 'inc/auth.php';
require_once '../inc/db.php';

function eventFormRedirect(string $type, string $text): void
{
    $_SESSION['event_notice'] = ['type' => $type, 'text' => $text];
    if ($type === 'success') {
        unset($_SESSION['event_form_values']);
        header('Location: events.php');
    } else {
        $formValues = [];
        foreach (['title', 'event_type', 'event_date', 'event_time', 'venue', 'capacity', 'payment_mode', 'booking_fee', 'description'] as $field) {
            $value = $_POST[$field] ?? '';
            $formValues[$field] = is_string($value) ? $value : '';
        }
        $_SESSION['event_form_values'] = $formValues;
        $eventId = filter_var($_POST['event_id'] ?? null, FILTER_VALIDATE_INT);
        header('Location: add-event.php' . ($eventId && $eventId > 0 ? '?id=' . $eventId : ''));
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: events.php');
    exit;
}
$token = $_POST['csrf_token'] ?? '';
$sessionToken = $_SESSION['event_csrf'] ?? '';
if (!is_string($token) || !is_string($sessionToken) || $sessionToken === '' || !hash_equals($sessionToken, $token)) {
    eventFormRedirect('error', 'Your form expired. Reload the page and try again.');
}

$eventColumnCheck = mysqli_query($conn, "SHOW COLUMNS FROM events LIKE 'booking_fee'");
if ($eventColumnCheck && mysqli_num_rows($eventColumnCheck) === 0) {
    mysqli_query($conn, "ALTER TABLE events ADD COLUMN booking_fee DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER capacity");
}

$orgId = (int) ($_SESSION['org_id'] ?? 0);
$editEventId = filter_var($_POST['event_id'] ?? null, FILTER_VALIDATE_INT);
if (isset($_POST['event_id']) && (!$editEventId || $editEventId < 1)) {
    eventFormRedirect('error', 'The event identifier is invalid.');
}
$title = trim((string) ($_POST['title'] ?? ''));
$eventType = trim((string) ($_POST['event_type'] ?? ''));
$eventDateInput = (string) ($_POST['event_date'] ?? '');
$eventTimeInput = trim((string) ($_POST['event_time'] ?? ''));
$venue = trim((string) ($_POST['venue'] ?? ''));
$description = trim((string) ($_POST['description'] ?? ''));
$capacityInput = trim((string) ($_POST['capacity'] ?? ''));
$paymentMode = (string) ($_POST['payment_mode'] ?? '');
$bookingFeeInput = trim((string) ($_POST['booking_fee'] ?? ''));
$date = DateTimeImmutable::createFromFormat('!Y-m-d', $eventDateInput, new DateTimeZone('Africa/Lagos'));
$dateErrors = DateTimeImmutable::getLastErrors();
$time = $eventTimeInput === '' ? null : DateTimeImmutable::createFromFormat('!H:i', $eventTimeInput);
$timeErrors = DateTimeImmutable::getLastErrors();
$eventDateTime = DateTimeImmutable::createFromFormat(
    '!Y-m-d H:i',
    $eventDateInput . ' ' . ($eventTimeInput === '' ? '23:59' : $eventTimeInput),
    new DateTimeZone('Africa/Lagos')
);
$eventDateTimeErrors = DateTimeImmutable::getLastErrors();
$nowInLagos = new DateTimeImmutable('now', new DateTimeZone('Africa/Lagos'));
$capacity = null;
$bookingFee = 0.0;
if ($capacityInput !== '') {
    $capacity = filter_var($capacityInput, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4294967295]]);
}
if ($bookingFeeInput !== '') {
    $bookingFee = filter_var($bookingFeeInput, FILTER_VALIDATE_FLOAT);
    if ($bookingFee === false) {
        $bookingFee = -1.0;
    }
}
$isPaidEvent = $paymentMode === 'paystack';
if (!$isPaidEvent) {
    $bookingFee = 0.0;
}
if (
    $orgId < 1
    || !in_array($paymentMode, ['free', 'paystack'], true)
    || $title === ''
    || strlen($title) > 200
    || strlen($eventType) > 50
    || strlen($venue) > 255
    || strlen($description) > 5000
    || !$date
    || ($dateErrors && ($dateErrors['warning_count'] || $dateErrors['error_count']))
    || $date->format('Y-m-d') !== $eventDateInput
    || !$eventDateTime
    || ($eventDateTimeErrors && ($eventDateTimeErrors['warning_count'] || $eventDateTimeErrors['error_count']))
    || $eventDateTime < $nowInLagos
    || ($eventTimeInput !== '' && (!$time || ($timeErrors && ($timeErrors['warning_count'] || $timeErrors['error_count'])) || $time->format('H:i') !== $eventTimeInput))
    || ($capacityInput !== '' && $capacity === false)
    || ($isPaidEvent && ($bookingFeeInput === '' || $bookingFee <= 0 || $bookingFee > 1000000000))
) {
    eventFormRedirect('error', 'Enter a valid event name, future date, time, optional seat limit, and a booking fee for paid events.');
}

$timeSql = $eventTimeInput === '' ? null : $time->format('H:i:s');
$capacitySql = $capacityInput === '' ? null : (int) $capacity;
$bookingFeeSql = (float) $bookingFee;
if ($editEventId) {
    if (!mysqli_begin_transaction($conn)) {
        error_log('Event edit transaction could not start: ' . mysqli_error($conn));
        eventFormRedirect('error', 'The event could not be updated. Please try again later.');
    }
    $existingStmt = mysqli_prepare(
        $conn,
        "SELECT booking_fee FROM events WHERE id = ? AND org_id = ? AND status = 'scheduled' FOR UPDATE"
    );
    if (!$existingStmt) {
        mysqli_rollback($conn);
        error_log('Event edit lookup could not be prepared: ' . mysqli_error($conn));
        eventFormRedirect('error', 'The event could not be updated. Please try again later.');
    }
    mysqli_stmt_bind_param($existingStmt, 'ii', $editEventId, $orgId);
    if (!mysqli_stmt_execute($existingStmt)) {
        mysqli_rollback($conn);
        error_log('Event edit lookup failed: ' . mysqli_stmt_error($existingStmt));
        mysqli_stmt_close($existingStmt);
        eventFormRedirect('error', 'The event could not be updated. Please try again later.');
    }
    $existingResult = mysqli_stmt_get_result($existingStmt);
    $existingEvent = $existingResult ? mysqli_fetch_assoc($existingResult) : null;
    mysqli_stmt_close($existingStmt);
    if (!$existingEvent) {
        mysqli_rollback($conn);
        eventFormRedirect('error', 'This event is unavailable or has been cancelled.');
    }

    $bookingCountStmt = mysqli_prepare($conn, "SELECT COUNT(*) AS booked_count FROM event_rsvps WHERE event_id = ? AND status = 'booked'");
    if (!$bookingCountStmt) {
        mysqli_rollback($conn);
        error_log('Event booking count query could not be prepared: ' . mysqli_error($conn));
        eventFormRedirect('error', 'The event could not be updated. Please try again later.');
    }
    mysqli_stmt_bind_param($bookingCountStmt, 'i', $editEventId);
    if (!mysqli_stmt_execute($bookingCountStmt)) {
        mysqli_rollback($conn);
        error_log('Event booking count query failed: ' . mysqli_stmt_error($bookingCountStmt));
        mysqli_stmt_close($bookingCountStmt);
        eventFormRedirect('error', 'The event could not be updated. Please try again later.');
    }
    $bookingCountResult = mysqli_stmt_get_result($bookingCountStmt);
    $bookingCountRow = $bookingCountResult ? mysqli_fetch_assoc($bookingCountResult) : null;
    mysqli_stmt_close($bookingCountStmt);
    $bookedCount = (int) ($bookingCountRow['booked_count'] ?? 0);
    if ($capacitySql !== null && $capacitySql < $bookedCount) {
        mysqli_rollback($conn);
        eventFormRedirect('error', 'The seat limit cannot be lower than the number of members already booked.');
    }

    if ((int) round((float) $existingEvent['booking_fee'] * 100) !== (int) round($bookingFeeSql * 100)) {
        $paymentCountStmt = mysqli_prepare(
            $conn,
            "SELECT COUNT(*) AS payment_count FROM finance_transactions
             WHERE type = 'event' AND status IN ('pending', 'successful')
               AND reference LIKE CONCAT('EVT-', ?, '-%')"
        );
        if (!$paymentCountStmt) {
            mysqli_rollback($conn);
            error_log('Event payment count query could not be prepared: ' . mysqli_error($conn));
            eventFormRedirect('error', 'The event could not be updated. Please try again later.');
        }
        mysqli_stmt_bind_param($paymentCountStmt, 'i', $editEventId);
        if (!mysqli_stmt_execute($paymentCountStmt)) {
            mysqli_rollback($conn);
            error_log('Event payment count query failed: ' . mysqli_stmt_error($paymentCountStmt));
            mysqli_stmt_close($paymentCountStmt);
            eventFormRedirect('error', 'The event could not be updated. Please try again later.');
        }
        $paymentCountResult = mysqli_stmt_get_result($paymentCountStmt);
        $paymentCountRow = $paymentCountResult ? mysqli_fetch_assoc($paymentCountResult) : null;
        mysqli_stmt_close($paymentCountStmt);
        if ((int) ($paymentCountRow['payment_count'] ?? 0) > 0) {
            mysqli_rollback($conn);
            eventFormRedirect('error', 'The booking fee cannot change while this event has pending or successful payments.');
        }
    }

    $updateStmt = mysqli_prepare(
        $conn,
        "UPDATE events
         SET title = ?, event_type = NULLIF(?, ''), event_date = ?, event_time = ?, venue = NULLIF(?, ''),
             capacity = ?, booking_fee = ?, description = NULLIF(?, '')
         WHERE id = ? AND org_id = ? AND status = 'scheduled'"
    );
    if (!$updateStmt) {
        mysqli_rollback($conn);
        error_log('Event update could not be prepared: ' . mysqli_error($conn));
        eventFormRedirect('error', 'The event could not be updated. Please try again later.');
    }
    $timeValue = $timeSql ?? '';
    mysqli_stmt_bind_param($updateStmt, 'sssssidsii', $title, $eventType, $eventDateInput, $timeValue, $venue, $capacitySql, $bookingFeeSql, $description, $editEventId, $orgId);
    if (!mysqli_stmt_execute($updateStmt)) {
        mysqli_rollback($conn);
        error_log('Event update failed: ' . mysqli_stmt_error($updateStmt));
        mysqli_stmt_close($updateStmt);
        eventFormRedirect('error', 'The event could not be updated. Please try again later.');
    }
    mysqli_stmt_close($updateStmt);
    if (!mysqli_commit($conn)) {
        mysqli_rollback($conn);
        error_log('Event update transaction could not commit: ' . mysqli_error($conn));
        eventFormRedirect('error', 'The event could not be updated. Please try again later.');
    }
    eventFormRedirect('success', 'Event updated. Members in your organization can see the changes.');
}

$stmt = mysqli_prepare(
    $conn,
    "INSERT INTO events (org_id, title, event_type, event_date, event_time, venue, capacity, booking_fee, description, status)
     VALUES (?, ?, NULLIF(?, ''), ?, ?, NULLIF(?, ''), ?, ?, NULLIF(?, ''), 'scheduled')"
);
if (!$stmt) {
    error_log('Event insert could not be prepared: ' . mysqli_error($conn));
    eventFormRedirect('error', 'The event could not be saved. Please try again later.');
}
$timeValue = $timeSql ?? '';
mysqli_stmt_bind_param($stmt, 'isssssids', $orgId, $title, $eventType, $eventDateInput, $timeValue, $venue, $capacitySql, $bookingFeeSql, $description);
if (!mysqli_stmt_execute($stmt)) {
    error_log('Event insert failed: ' . mysqli_stmt_error($stmt));
    mysqli_stmt_close($stmt);
    eventFormRedirect('error', 'The event could not be saved. Please try again later.');
}
mysqli_stmt_close($stmt);
eventFormRedirect('success', 'Event created. Members in your organization can now see it.');
