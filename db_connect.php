<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$dbHost = getenv('PAYROLLCARE_DB_HOST');
$dbUser = getenv('PAYROLLCARE_DB_USER');
$dbPassword = getenv('PAYROLLCARE_DB_PASSWORD');
$dbName = getenv('PAYROLLCARE_DB_NAME') ?: 'payrollcare_db';

if ($dbHost === false || $dbHost === '' || $dbUser === false || $dbUser === '' || $dbPassword === false) {
    throw new RuntimeException('Database configuration is missing. Set PAYROLLCARE_DB_HOST, PAYROLLCARE_DB_USER and PAYROLLCARE_DB_PASSWORD.');
}

$conn = new mysqli($dbHost, $dbUser, $dbPassword, $dbName);
$conn->set_charset('utf8mb4');
