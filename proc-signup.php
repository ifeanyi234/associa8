<?php
require_once "inc/db.php";
require_once "inc/db-query.php";
require_once "inc/subscription.php";

function field($key) {
    return isset($_POST[$key]) ? trim((string) $_POST[$key]) : '';
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Organization Data
    $orgName = field('orgName');
    $orgType = field('orgType');
    $orgEmail = field('orgEmail');
    $orgPhone = field('orgPhone');
    $orgCountry = field('orgCountry');
    $orgState = field('orgState');
    $orgPricing = field('orgPricing');
    if (!subscription_plan($orgPricing)) {
        $orgPricing = 'basic';
    }
    $orgMembers = (int) field('orgMembers');

    // 2. Admin Data
    $adminFirstName = field('adminFirstName');
    $adminLastName = field('adminLastName');
    $adminEmail = field('adminEmail');
    // admin-info.phone is a BIGINT column: keep digits only.
    $adminPhone = preg_replace('/\D+/', '', field('adminPhone'));
    $adminJobTitle = field('adminJobTitle');
    // Whoever registers the organisation owns it. Only super_admin can manage
    // administrators, and other values (e.g. the old "manager") cannot sign in.
    $adminRole = 'super_admin';

    // 3. Account Data
    $accUsername = field('accUsername');
    $accPassword = field('accPassword');
    $accConfirm = field('accConfirmPassword');

    if ($orgName === '' || $orgEmail === '' || $adminEmail === '' || $accUsername === '' || $accPassword === '') {
        header("Location: signup.php?status=error&msg=" . urlencode("Please complete all required fields."));
        exit;
    }
    if (!filter_var($orgEmail, FILTER_VALIDATE_EMAIL) || !filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
        header("Location: signup.php?status=error&msg=" . urlencode("Please enter valid email addresses."));
        exit;
    }

    if (strlen($accPassword) < 8) {
        header("Location: signup.php?status=error&msg=" . urlencode("Choose a password of at least 8 characters."));
        exit;
    }

    // Validate Password Match
    if ($accPassword !== $accConfirm) {
        header("Location: signup.php?status=error&msg=" . urlencode("Error: Passwords do not match."));
        exit;
    }

    // Check duplicates before inserting anything
    if (db_fetch_one($conn, "SELECT id FROM `org-info` WHERE email = ? LIMIT 1", [$orgEmail])) {
        header("Location: signup.php?status=error&msg=" . urlencode("An Organization with this email already exists."));
        exit;
    }

    if (db_fetch_one($conn, "SELECT id FROM `admin-info` WHERE email = ? LIMIT 1", [$adminEmail])) {
        header("Location: signup.php?status=error&msg=" . urlencode("An admin with this email already exists."));
        exit;
    }

    if (db_fetch_one($conn, "SELECT id FROM `acc-info` WHERE username = ? LIMIT 1", [$accUsername])) {
        header("Location: signup.php?status=error&msg=" . urlencode("Username already exists."));
        exit;
    }

    // Securely Hash Password
    $hashedPassword = password_hash($accPassword, PASSWORD_DEFAULT);

    mysqli_begin_transaction($conn);

    // Insert into `org-info`
    $query_org = db_query(
        $conn,
        "INSERT INTO `org-info` (`name`, `type`, `email`, `phone`, `country`, `state`, `pricing`, `total-members`)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
        [$orgName, $orgType, $orgEmail, $orgPhone, $orgCountry, $orgState, $orgPricing, $orgMembers]
    );
    if (!$query_org) {
        mysqli_rollback($conn);
        header("Location: signup.php?status=error&msg=" . urlencode("Something went wrong while creating your organization."));
        exit;
    }
    $orgId = (int) mysqli_insert_id($conn);

    // Insert into `acc-info`
    $query_acc = db_query(
        $conn,
        "INSERT INTO `acc-info` (`org_id`, `username`, `password`, `otp`) VALUES (?, ?, ?, ?)",
        [$orgId, $accUsername, $hashedPassword, '']
    );
    if (!$query_acc) {
        mysqli_rollback($conn);
        header("Location: signup.php?status=error&msg=" . urlencode("Something went wrong while creating your account."));
        exit;
    }
    $accId = (int) mysqli_insert_id($conn);

    // Insert into `admin-info`
    $query_admin = db_query(
        $conn,
        "INSERT INTO `admin-info` (`org_id`, `acc_id`, `first-name`, `last-name`, `email`, `phone`, `job-title`, `role`)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
        [$orgId, $accId, $adminFirstName, $adminLastName, $adminEmail, $adminPhone !== '' ? $adminPhone : null, $adminJobTitle, $adminRole]
    );

    // Basic starts a free trial; paid-from-day-one plans wait for the first Paystack payment.
    if ($query_admin && subscription_start($conn, $orgId, $orgPricing) && mysqli_commit($conn)) {
        $trialDays = (int) (subscription_plan($orgPricing)['trial_days'] ?? 0);
        header("Location: signup.php?status=success&plan=" . urlencode($orgPricing) . ($trialDays > 0 ? '&trial=' . $trialDays : ''));
        exit;
    }

    mysqli_rollback($conn);
    header("Location: signup.php?status=error&msg=" . urlencode("Something went wrong. Please try again."));
    exit;
}

header("Location: signup.php");
exit;
