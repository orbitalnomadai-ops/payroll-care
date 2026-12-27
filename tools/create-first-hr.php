<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit("Not found.\n");
}

require_once __DIR__ . '/../db_connect.php';

// Read initial HR credentials from a one-time command-line environment.
// İlk İK hesabı bilgilerini tek kullanımlık komut satırı ortamından oku.
$username = trim((string)getenv('PAYROLLCARE_BOOTSTRAP_HR_USERNAME'));
$email = filter_var((string)getenv('PAYROLLCARE_BOOTSTRAP_HR_EMAIL'), FILTER_VALIDATE_EMAIL);
$password = (string)getenv('PAYROLLCARE_BOOTSTRAP_HR_PASSWORD');

if ($username === '' || !$email || strlen($password) < 12) {
    fwrite(STDERR, "Set PAYROLLCARE_BOOTSTRAP_HR_USERNAME, PAYROLLCARE_BOOTSTRAP_HR_EMAIL and PAYROLLCARE_BOOTSTRAP_HR_PASSWORD (minimum 12 characters).\n");
    exit(2);
}

$lockResult = $conn->query("SELECT GET_LOCK('payrollcare_initial_hr_bootstrap', 10) AS lock_acquired")->fetch_assoc();
if ((int)($lockResult['lock_acquired'] ?? 0) !== 1) {
    fwrite(STDERR, "Could not acquire the initial-HR setup lock. Try again.\n");
    exit(3);
}

try {
    $check = $conn->prepare('SELECT hrmId FROM hrminfo LIMIT 1');
    $check->execute();
    $existing = $check->get_result()->fetch_assoc();
    $check->close();
    if ($existing) {
        throw new RuntimeException('An HR account already exists. Bootstrap is disabled.');
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    if (!is_string($passwordHash)) {
        throw new RuntimeException('The HR password could not be hashed.');
    }

    $insert = $conn->prepare('INSERT INTO hrminfo (username, email, password) VALUES (?, ?, ?)');
    $insert->bind_param('sss', $username, $email, $passwordHash);
    $insert->execute();
    $insert->close();

    fwrite(STDOUT, "Initial HR account created. Remove the PAYROLLCARE_BOOTSTRAP_HR_* environment variables now.\n");
} catch (Throwable $error) {
    fwrite(STDERR, $error->getMessage() . "\n");
    exit(1);
} finally {
    $conn->query("SELECT RELEASE_LOCK('payrollcare_initial_hr_bootstrap')");
    $conn->close();
}
