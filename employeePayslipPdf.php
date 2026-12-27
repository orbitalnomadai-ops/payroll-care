<?php
require_once __DIR__ . '/includes/security.php';
payrollcare_require_hr();
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/render_payslip_pdf.php';

$id = filter_input(INPUT_GET, 'userID', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    http_response_code(400);
    exit('Invalid payslip identifier.');
}
$stmt = $conn->prepare('SELECT id, empCode, empName, salaryMonth, weeklyOvertime, hourlyPayment, basicSalary, overAmount, totalEarnings, taxAmount, insAmount, sanAmount, totalDeductions, netAmount FROM salaryinfo WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$row) {
    http_response_code(404);
    exit('Payslip not found.');
}
payrollcare_output_payslip($row);
