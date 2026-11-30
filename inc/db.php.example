<?php
// Database connection. Credentials come only from the environment / .env file (see .env.example).
require_once __DIR__ . '/env.php';

$host = associa8_env('ASSOCIA8_DB_HOST', 'localhost');
$db_port = (int) associa8_env('ASSOCIA8_DB_PORT', '3306');
$db_name = associa8_env('ASSOCIA8_DB_NAME');
$db_user = associa8_env('ASSOCIA8_DB_USER');
$db_password = associa8_env('ASSOCIA8_DB_PASSWORD');

if ($db_name === '' || $db_user === '' || $db_password === '') {
    error_log('Associa8 database configuration is incomplete: set ASSOCIA8_DB_NAME, ASSOCIA8_DB_USER and ASSOCIA8_DB_PASSWORD in .env.');
    http_response_code(500);
    exit('Database configuration is incomplete.');
}

mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect($host, $db_user, $db_password, $db_name, $db_port);
unset($db_password);

if (!$conn) {
    error_log('Associa8 database connection failed: ' . mysqli_connect_error());
    http_response_code(500);
    exit('Database connection is unavailable.');
}

mysqli_set_charset($conn, 'utf8mb4');

require_once __DIR__ . '/db-query.php';
