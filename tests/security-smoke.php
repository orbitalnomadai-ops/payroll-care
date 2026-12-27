<?php
require_once __DIR__ . '/../includes/security.php';
$mode = $argv[1] ?? 'valid';
if ($mode === 'get') {
    $_SERVER['REQUEST_METHOD'] = 'GET';
    payrollcare_require_post();
    echo 'ERROR: GET was accepted by a POST-only route.';
    exit(1);
}
if ($mode === 'invalid') {
    $_POST['csrf_token'] = 'invalid-token';
    payrollcare_verify_csrf();
    echo 'ERROR: invalid CSRF token was accepted.';
    exit(1);
}
if ($mode === 'forbidden') {
    $_SESSION['email'] = 'test@example.invalid';
$_SESSION['userType'] = 'users2';
    payrollcare_require_hr();
    echo 'ERROR: insufficient role was accepted.';
    exit(1);
}
$token = payrollcare_csrf_token();
if (!preg_match('/\A[a-f0-9]{64}\z/', $token)) {
    fwrite(STDERR, "CSRF token format is invalid.\n");
    exit(1);
}
$_POST['csrf_token'] = $token;
payrollcare_verify_csrf();
echo "CSRF token generation and acceptance passed.\n";
