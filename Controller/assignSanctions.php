<?php
require_once __DIR__ . '/../includes/security.php';
payrollcare_require_hr();
payrollcare_require_post();
require_once __DIR__ . '/../db_connect.php';

$employeeId = filter_input(INPUT_POST, 'empID', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$description = trim((string)($_POST['sancDecription'] ?? ''));
$amountRaw = $_POST['amount'] ?? null;

$descriptionLength = function_exists('mb_strlen') ? mb_strlen($description, 'UTF-8') : strlen($description);
if (!$employeeId || $description === '' || $descriptionLength > 255 || !is_scalar($amountRaw) || !is_numeric((string)$amountRaw)) {
    $_SESSION['message'] = 'Please provide a valid employee, description and amount.';
    header('Location: ../employeeTable.php');
    exit;
}

$amount = (int)$amountRaw;
if ((string)$amount !== (string)$amountRaw && (float)$amountRaw !== (float)$amount) {
    $_SESSION['message'] = 'The sanction amount must be a whole number.';
    header('Location: ../employeeTable.php');
    exit;
}
if ($amount < 0) {
    $_SESSION['message'] = 'The sanction amount cannot be negative.';
    header('Location: ../employeeTable.php');
    exit;
}

// Load employee identity from the database instead of trusting submitted hidden fields.
// Gizli form alanlarına güvenmek yerine çalışan kimliğini veritabanından al.
$employeeQuery = $conn->prepare('SELECT emp_code, full_name FROM employeesinfo WHERE empID = ? LIMIT 1');
$employeeQuery->bind_param('i', $employeeId);
$employeeQuery->execute();
$employee = $employeeQuery->get_result()->fetch_assoc();
$employeeQuery->close();

if (!$employee) {
    $_SESSION['message'] = 'The selected employee was not found.';
    header('Location: ../employeeTable.php');
    exit;
}

// The supplied schema permits one active sanction record per employee.
// Verilen şema çalışan başına tek bir aktif yaptırım kaydına izin verir.
$duplicateQuery = $conn->prepare('SELECT sanID FROM sanctionsinfo WHERE empID = ? LIMIT 1');
$duplicateQuery->bind_param('i', $employeeId);
$duplicateQuery->execute();
$duplicate = $duplicateQuery->get_result()->fetch_assoc();
$duplicateQuery->close();

if ($duplicate) {
    $_SESSION['message'] = 'A sanction record already exists for this employee. Review the existing record before adding another.';
    header('Location: ../employeeTable.php');
    exit;
}

$monthYear = date('F Y');
$status = 'Incomplete';
$insert = $conn->prepare('INSERT INTO sanctionsinfo (emp_code, full_name, description, amount, sanctionMonthYear, status, empID) VALUES (?, ?, ?, ?, ?, ?, ?)');
$insert->bind_param('sssissi', $employee['emp_code'], $employee['full_name'], $description, $amount, $monthYear, $status, $employeeId);

if ($insert->execute()) {
    $_SESSION['message'] = 'Sanction assigned successfully.';
} else {
    error_log('PayrollCare sanction insert failed: ' . $insert->error);
    $_SESSION['message'] = 'The sanction could not be assigned. Please review the employee and try again.';
}
$insert->close();
header('Location: ../employeeTable.php');
exit;
