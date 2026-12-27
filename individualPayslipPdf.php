<?php
require_once __DIR__ . '/includes/security.php';
payrollcare_require_employee();
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/render_payslip_pdf.php';

$id = filter_input(INPUT_GET, 'userID', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    http_response_code(400);
    exit('Invalid payslip identifier.');
}
$stmt = $conn->prepare('SELECT s.id, s.empCode, s.empName, s.salaryMonth, s.weeklyOvertime, s.hourlyPayment, s.basicSalary, s.overAmount, s.totalEarnings, s.taxAmount, s.insAmount, s.sanAmount, s.totalDeductions, s.netAmount FROM salaryinfo s INNER JOIN employeesinfo e ON e.emp_code = s.empCode WHERE s.id = ? AND e.email = ? LIMIT 1');
$stmt->bind_param('is', $id, $_SESSION['email']);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$row) {
    http_response_code(404);
    exit('Payslip not found.');
}
payrollcare_output_payslip($row);
