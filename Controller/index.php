<?php
require_once __DIR__ . '/../includes/security.php';
payrollcare_require_login();

if ($_SESSION['userType'] === 'users1') {
    header('Location: ../indexHRM.php');
    exit;
}
if ($_SESSION['userType'] === 'users2') {
    header('Location: ../indexEmployee.php');
    exit;
}

http_response_code(403);
exit('Forbidden: unrecognized account type.');
