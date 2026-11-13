<?php
$paystackHelper = __DIR__ . '/../inc/paystack.php';
if (!file_exists($paystackHelper)) {
    fwrite(STDERR, "FAIL: Paystack helper file is missing\n");
    exit(1);
}

$eventForm = file_get_contents(__DIR__ . '/../admin/add-event.php');
if ($eventForm === false) {
    fwrite(STDERR, "FAIL: unable to read admin/add-event.php\n");
    exit(1);
}
if (strpos($eventForm, 'booking_fee') === false && strpos($eventForm, 'Booking fee') === false) {
    fwrite(STDERR, "FAIL: event creation form is missing the booking fee field\n");
    exit(1);
}
if (
    strpos($eventForm, 'name="payment_mode"') === false
    || strpos($eventForm, 'value="free"') === false
    || strpos($eventForm, 'value="paystack"') === false
    || strpos($eventForm, 'id="booking-fee-group"') === false
    || strpos($eventForm, 'name="event_id"') === false
) {
    fwrite(STDERR, "FAIL: event payment mode or edit form controls are missing\n");
    exit(1);
}

$eventProcessor = file_get_contents(__DIR__ . '/../admin/proc-save-event.php');
$adminEvents = file_get_contents(__DIR__ . '/../admin/events.php');
$memberEvents = file_get_contents(__DIR__ . '/../admin/member/events.php');
$paymentPage = file_get_contents(__DIR__ . '/../admin/member/payment.php');
$modalScript = file_get_contents(__DIR__ . '/../js/modal.js');
if (
    $eventProcessor === false
    || strpos($eventProcessor, "in_array(\$paymentMode, ['free', 'paystack'], true)") === false
    || strpos($eventProcessor, 'INSERT INTO events') === false
    || strpos($eventProcessor, 'UPDATE events') === false
    || strpos($eventProcessor, 'seat limit cannot be lower') === false
    || $adminEvents === false
    || strpos($adminEvents, 'add-event.php?id=') === false
    || $memberEvents === false
    || strpos($memberEvents, 'data-app-modal-notice') === false
    || $paymentPage === false
    || strpos($paymentPage, 'data-app-modal-notice') === false
    || $modalScript === false
    || strpos($modalScript, 'data-app-modal-notice') === false
) {
    fwrite(STDERR, "FAIL: event editing, payment-mode handling, or success/error popup wiring is missing\n");
    exit(1);
}

if ($memberEvents === false) {
    fwrite(STDERR, "FAIL: unable to read admin/member/events.php\n");
    exit(1);
}
if (strpos($memberEvents, 'booking fee') === false && strpos($memberEvents, 'NGN') === false) {
    fwrite(STDERR, "FAIL: member events page is not showing event fee information\n");
    exit(1);
}

$rsvpProcessor = file_get_contents(__DIR__ . '/../admin/member/proc-event-rsvp.php');
$paymentCallback = file_get_contents(__DIR__ . '/../admin/member/handle-event-payment.php');
if (
    $rsvpProcessor === false
    || strpos($rsvpProcessor, 'associa8_paystack_initialize_checkout') === false
    || strpos($rsvpProcessor, 'booking_fee') === false
) {
    fwrite(STDERR, "FAIL: paid event booking does not initialize Paystack checkout\n");
    exit(1);
}
if (
    $paymentCallback === false
    || strpos($paymentCallback, "['amount']") === false
    || strpos($paymentCallback, "['reference']") === false
    || strpos($paymentCallback, "['currency']") === false
) {
    fwrite(STDERR, "FAIL: event payment callback does not validate the verified transaction\n");
    exit(1);
}

echo "Paid events initialize Paystack checkout and validate the callback transaction.\n";
