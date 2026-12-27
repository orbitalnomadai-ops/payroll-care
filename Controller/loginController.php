<?php
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../db_connect.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}
payrollcare_verify_csrf();

$email = filter_input(INPUT_POST, 'userEmail', FILTER_VALIDATE_EMAIL);
$passwordInput = $_POST['userPass'] ?? '';
if (!$email || !is_string($passwordInput) || $passwordInput === '') {
    $_SESSION['message'] = 'Invalid email or password.';
    header('Location: ../login.php');
    exit;
}

$account = null;
$accountType = null;
$stmt = $conn->prepare('SELECT password FROM hrminfo WHERE email = ? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$account = $stmt->get_result()->fetch_assoc();
$stmt->close();
if ($account) {
    $accountType = 'users1';
} else {
    $stmt = $conn->prepare('SELECT password FROM employeesinfo WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $account = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($account) {
        $accountType = 'users2';
    }
}

if ($account && password_verify($passwordInput, $account['password'])) {
    session_regenerate_id(true);
    unset($_SESSION['payrollcare_csrf_token']);
    $_SESSION['email'] = $email;
    $_SESSION['userType'] = $accountType;
    $_SESSION['last_activity'] = time();
    header('Location: ' . ($accountType === 'users1' ? '../indexHRM.php' : '../indexEmployee.php'));
    exit;
}

$_SESSION['message'] = 'Invalid email or password.';
header('Location: ../login.php');
exit;
