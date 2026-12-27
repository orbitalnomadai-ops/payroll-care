<?php
require_once __DIR__ . '/includes/security.php';
payrollcare_require_hr();
payrollcare_require_post();
require_once __DIR__ . '/db_connect.php';

$id = filter_input(INPUT_POST, 'userID', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    $_SESSION['message'] = 'Invalid record identifier.';
    header('Location: employeeBonusTable.php');
    exit;
}

$stmt = $conn->prepare('DELETE FROM `bonusinfo` WHERE `bonID` = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$_SESSION['message'] = $stmt->affected_rows === 1 ? 'Data deleted successfully.' : 'No matching record was deleted.';
$stmt->close();
header('Location: employeeBonusTable.php');
exit;
