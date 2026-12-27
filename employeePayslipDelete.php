<?php
require_once __DIR__ . '/includes/security.php';
payrollcare_require_hr();
payrollcare_require_post();
require_once __DIR__ . '/db_connect.php';

$id = filter_input(INPUT_POST, 'userID', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    $_SESSION['message'] = 'Invalid record identifier.';
    header('Location: employeePayslipTable.php');
    exit;
}

$stmt = $conn->prepare('DELETE FROM `salaryinfo` WHERE `id` = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$_SESSION['message'] = $stmt->affected_rows === 1 ? 'Data deleted successfully.' : 'No matching record was deleted.';
$stmt->close();
header('Location: employeePayslipTable.php');
exit;
