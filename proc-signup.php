<?php
require_once "inc/db.php";
require_once "inc/db-query.php";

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
    $orgMembers = (int) field('orgMembers');

    // 2. Admin Data
    $adminFirstName = field('adminFirstName');
    $adminLastName = field('adminLastName');
    $adminEmail = field('adminEmail');
    $adminPhone = field('adminPhone');
    $adminJobTitle = field('adminJobTitle');
    $adminRole = field('adminRole');

    // 3. Account Data
    $accUsername = field('accUsername');
    $accPassword = field('accPassword');
    $accConfirm = field('accConfirmPassword');
    $accOtp = field('accOtp');

    if ($orgName === '' || $orgEmail === '' || $adminEmail === '' || $accUsername === '' || $accPassword === '') {
        header("Location: signup.php?status=error&msg=" . urlencode("Please complete all required fields."));
        exit;
    }
    if (!filter_var($orgEmail, FILTER_VALIDATE_EMAIL) || !filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
        header("Location: signup.php?status=error&msg=" . urlencode("Please enter valid email addresses."));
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
        [$orgId, $accUsername, $hashedPassword, $accOtp]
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
        [$orgId, $accId, $adminFirstName, $adminLastName, $adminEmail, $adminPhone, $adminJobTitle, $adminRole]
    );

    if ($query_admin) {
        mysqli_commit($conn);
        header("Location: signup.php?status=success");
        exit;
    }

    mysqli_rollback($conn);
    header("Location: signup.php?status=error&msg=" . urlencode("Something went wrong. Please try again."));
    exit;
}

header("Location: signup.php");
exit;
