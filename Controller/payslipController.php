<?php
require_once __DIR__ . '/../includes/security.php';
payrollcare_require_hr();
payrollcare_require_post();
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../includes/payroll_calculation.php';

$employeeId = filter_input(INPUT_POST, 'empID', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$salaryMonth = trim((string)($_POST['salaryMonth'] ?? ''));
$weeklyOvertime = filter_var($_POST['weeklyOvertime'] ?? null, FILTER_VALIDATE_INT);
$monthDate = DateTime::createFromFormat('!Y-m', $salaryMonth);
$monthValid = $monthDate instanceof DateTime && $monthDate->format('Y-m') === $salaryMonth;

if (!$employeeId || !$monthValid || $weeklyOvertime === false || !in_array($weeklyOvertime, [0, 8, 16, 20], true)) {
    $_SESSION['message'] = 'Invalid employee, salary month or overtime selection.';
    header('Location: ../employeeTable.php');
    exit;
}

$employeeStmt = $conn->prepare('SELECT emp_code, full_name, grade FROM employeesinfo WHERE empID = ? LIMIT 1');
$employeeStmt->bind_param('i', $employeeId);
$employeeStmt->execute();
$employee = $employeeStmt->get_result()->fetch_assoc();
$employeeStmt->close();
if (!$employee) {
    http_response_code(404);
    exit('Employee record not found.');
}

$salaryStmt = $conn->prepare('SELECT hourlyPayment, basicSalary FROM basicsalaryinfo WHERE grade = ? LIMIT 1');
$salaryStmt->bind_param('s', $employee['grade']);
$salaryStmt->execute();
$salaryConfig = $salaryStmt->get_result()->fetch_assoc();
$salaryStmt->close();
if (!$salaryConfig) {
    $_SESSION['message'] = 'No salary configuration exists for this employee grade.';
    header('Location: ../employeeTable.php');
    exit;
}

$deductionStmt = $conn->prepare('SELECT deductionTypes, rate FROM deductioninfo WHERE deductionTypes IN (?, ?)');
$taxName = 'Taxes';
$insuranceName = 'Insurance';
$deductionStmt->bind_param('ss', $taxName, $insuranceName);
$deductionStmt->execute();
$deductionResult = $deductionStmt->get_result();
$deductionRates = [];
while ($deduction = $deductionResult->fetch_assoc()) {
    $deductionRates[$deduction['deductionTypes']] = (float)$deduction['rate'];
}
$deductionStmt->close();
if (!array_key_exists('Taxes', $deductionRates) || !array_key_exists('Insurance', $deductionRates)) {
    $_SESSION['message'] = 'Tax and insurance rates must be configured before generating a payslip.';
    header('Location: ../employeeTable.php');
    exit;
}

$sanctionStmt = $conn->prepare('SELECT amount FROM sanctionsinfo WHERE empID = ? LIMIT 1');
$sanctionStmt->bind_param('i', $employeeId);
$sanctionStmt->execute();
$sanctionRow = $sanctionStmt->get_result()->fetch_assoc();
$sanctionStmt->close();
$sanctionAmount = $sanctionRow ? (float)$sanctionRow['amount'] : 0.0;

$hourlyPayment = (float)$salaryConfig['hourlyPayment'];
$basicSalary = (float)$salaryConfig['basicSalary'];
$amounts = payrollcare_calculate_amounts(
    $basicSalary,
    $hourlyPayment,
    $weeklyOvertime,
    $deductionRates['Taxes'],
    $deductionRates['Insurance'],
    $sanctionAmount
);
$overAmount = $amounts['overtime_amount'];
$totalEarnings = $amounts['total_earnings'];
$taxAmount = $amounts['tax_amount'];
$insuranceAmount = $amounts['insurance_amount'];
$sanctionAmount = $amounts['sanction_amount'];
$totalDeductions = $amounts['total_deductions'];
$netAmount = $amounts['net_amount'];

$duplicateStmt = $conn->prepare('SELECT id FROM salaryinfo WHERE empCode = ? AND salaryMonth = ? LIMIT 1');
$duplicateStmt->bind_param('ss', $employee['emp_code'], $salaryMonth);
$duplicateStmt->execute();
$duplicate = $duplicateStmt->get_result()->fetch_assoc();
$duplicateStmt->close();
if ($duplicate) {
    $_SESSION['message'] = 'A payslip already exists for this employee and month.';
    header('Location: ../employeeTable.php');
    exit;
}

$insertStmt = $conn->prepare('INSERT INTO salaryinfo (empCode, empName, salaryMonth, weeklyOvertime, hourlyPayment, basicSalary, overAmount, totalEarnings, taxAmount, insAmount, sanAmount, totalDeductions, netAmount) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
$insertStmt->bind_param('sssiiiiiiiiii', $employee['emp_code'], $employee['full_name'], $salaryMonth, $weeklyOvertime, $hourlyPayment, $basicSalary, $overAmount, $totalEarnings, $taxAmount, $insuranceAmount, $sanctionAmount, $totalDeductions, $netAmount);
$insertStmt->execute();
$insertStmt->close();

$_SESSION['message'] = 'Payslip generated successfully.';
header('Location: ../employeeTable.php');
exit;
