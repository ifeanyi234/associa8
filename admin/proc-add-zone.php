<?php
require_once "inc/auth.php";
require_once "../inc/db.php";
require_once "../inc/db-query.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add-zone.php');
    exit;
}

$type = $_POST['type'] ?? '';
$name = trim($_POST['name'] ?? '');
$coordinator = trim($_POST['coordinator_name'] ?? '');
$annualDuesInput = trim((string) ($_POST['annual_dues'] ?? ''));
$zoneId = (int) ($_POST['zone_id'] ?? 0);
$orgId = isset($_SESSION['org_id']) && $_SESSION['org_id'] !== null ? (int) $_SESSION['org_id'] : null;
$annualDuesIsValid = $annualDuesInput === ''
    || (preg_match('/^\d{1,10}(?:\.\d{1,2})?$/', $annualDuesInput) && (float) $annualDuesInput <= 9999999999.99);

if (
    $orgId === null || $orgId < 1
    || $name === '' || strlen($name) > 100 || strlen($coordinator) > 150
    || !$annualDuesIsValid
) {
    $message = $annualDuesIsValid
        ? 'Enter a valid name and coordinator before saving.'
        : 'Annual dues must be a non-negative amount with no more than two decimal places.';
    header('Location: add-zone.php?status=error&msg=' . urlencode($message));
    exit;
}
$annualDues = $annualDuesInput === '' ? '0.00' : $annualDuesInput;

if ($type === 'zone') {
    $statement = mysqli_prepare($conn, 'INSERT INTO zones (org_id, name, coordinator_name, annual_dues) VALUES (?, ?, ?, ?)');
    if ($statement) {
        mysqli_stmt_bind_param($statement, 'isss', $orgId, $name, $coordinator, $annualDues);
    }
} elseif ($type === 'subzone' && $zoneId > 0) {
    $zoneCheck = db_query($conn, "SELECT id FROM zones WHERE id = ? AND org_id = ? LIMIT 1", [(int) $zoneId, (int) $orgId]);
    if (!$zoneCheck || mysqli_num_rows($zoneCheck) === 0) {
        header('Location: add-zone.php?status=error&type=subzone&msg=' . urlencode('The selected parent zone does not belong to your organization.'));
        exit;
    }
    $statement = mysqli_prepare($conn, 'INSERT INTO subzones (zone_id, name, coordinator_name, annual_dues) VALUES (?, ?, ?, ?)');
    if ($statement) {
        mysqli_stmt_bind_param($statement, 'isss', $zoneId, $name, $coordinator, $annualDues);
    }
} else {
    header('Location: add-zone.php?status=error&msg=' . urlencode('Choose a valid zone action.'));
    exit;
}

$success = isset($statement) && $statement && mysqli_stmt_execute($statement);
$message = $success ? ucfirst($type) . ' created successfully.' : 'Could not save this record. It may already exist.';

header('Location: add-zone.php?status=' . ($success ? 'success' : 'error') . '&type=' . urlencode($type) . '&msg=' . urlencode($message));
exit;
