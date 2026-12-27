<?php

declare(strict_types=1);

require_once __DIR__ . '/../db_connect.php';

// Verify that the expected PayrollCare tables exist and that the bootstrapped HR account is stored as a password hash.
// Gerekli PayrollCare tablolarının varlığını ve ilk İK hesabının parola özeti olarak saklandığını doğrula.
$requiredTables = ['basicsalaryinfo', 'bonusinfo', 'deductioninfo', 'employeesinfo', 'hrminfo', 'salaryinfo', 'sanctionsinfo', 'saved_sessions'];
$result = $conn->query('SHOW TABLES');
$existing = [];
while ($row = $result->fetch_array(MYSQLI_NUM)) {
    $existing[] = $row[0];
}
foreach ($requiredTables as $table) {
    if (!in_array($table, $existing, true)) {
        throw new RuntimeException("Required table is missing: {$table}");
    }
}

$email = (string)getenv('PAYROLLCARE_BOOTSTRAP_HR_EMAIL');
$password = (string)getenv('PAYROLLCARE_BOOTSTRAP_HR_PASSWORD');
$stmt = $conn->prepare('SELECT password FROM hrminfo WHERE email = ? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$row || !password_verify($password, $row['password'])) {
    throw new RuntimeException('Initial HR account is missing or password verification failed.');
}

// Verify that employee identity and employee/month payslip uniqueness are enforced by the live schema.
// Canlı şemanın çalışan kimliği ve çalışan/ay bordro benzersizliğini zorunlu kıldığını doğrula.
$conn->begin_transaction();
try {
    $hash = password_hash('Synthetic-CI-Employee-Password-2026', PASSWORD_DEFAULT);
    $code = 'CI-EMPLOYEE-001';
    $name = 'Synthetic CI Employee';
    $employeeEmail = 'phase3-employee@example.invalid';
    $dob = '1990-01-01';
    $type = 'full-time';
    $grade = 'CI Grade';
    $experience = 1;
    $employeeInsert = $conn->prepare('INSERT INTO employeesinfo (emp_code, full_name, email, dob, emp_type, grade, experience, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $employeeInsert->bind_param('ssssssis', $code, $name, $employeeEmail, $dob, $type, $grade, $experience, $hash);
    $employeeInsert->execute();
    $employeeInsert->close();

    $duplicateRejected = false;
    try {
        $otherCode = 'CI-EMPLOYEE-002';
        $duplicateEmployee = $conn->prepare('INSERT INTO employeesinfo (emp_code, full_name, email, dob, emp_type, grade, experience, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $duplicateEmployee->bind_param('ssssssis', $otherCode, $name, $employeeEmail, $dob, $type, $grade, $experience, $hash);
        $duplicateEmployee->execute();
        $duplicateEmployee->close();
    } catch (mysqli_sql_exception $expected) {
        $duplicateRejected = ((int)$expected->getCode() === 1062);
    }
    if (!$duplicateRejected) {
        throw new RuntimeException('The database did not reject a duplicate employee email.');
    }

    $salaryMonth = '2026-01';
    $weeklyOvertime = 0;
    $hourlyPayment = 100;
    $basicSalary = 100000;
    $overAmount = 0;
    $totalEarnings = 100000;
    $taxAmount = 10000;
    $insuranceAmount = 5000;
    $sanctionAmount = 0;
    $totalDeductions = 15000;
    $netAmount = 85000;
    $salaryInsert = $conn->prepare('INSERT INTO salaryinfo (empCode, empName, salaryMonth, weeklyOvertime, hourlyPayment, basicSalary, overAmount, totalEarnings, taxAmount, insAmount, sanAmount, totalDeductions, netAmount) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $salaryInsert->bind_param('sssiiiiiiiiii', $code, $name, $salaryMonth, $weeklyOvertime, $hourlyPayment, $basicSalary, $overAmount, $totalEarnings, $taxAmount, $insuranceAmount, $sanctionAmount, $totalDeductions, $netAmount);
    $salaryInsert->execute();
    $salaryInsert->close();

    $duplicateSalaryRejected = false;
    try {
        $duplicateSalary = $conn->prepare('INSERT INTO salaryinfo (empCode, empName, salaryMonth, weeklyOvertime, hourlyPayment, basicSalary, overAmount, totalEarnings, taxAmount, insAmount, sanAmount, totalDeductions, netAmount) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $duplicateSalary->bind_param('sssiiiiiiiiii', $code, $name, $salaryMonth, $weeklyOvertime, $hourlyPayment, $basicSalary, $overAmount, $totalEarnings, $taxAmount, $insuranceAmount, $sanctionAmount, $totalDeductions, $netAmount);
        $duplicateSalary->execute();
        $duplicateSalary->close();
    } catch (mysqli_sql_exception $expected) {
        $duplicateSalaryRejected = ((int)$expected->getCode() === 1062);
    }
    if (!$duplicateSalaryRejected) {
        throw new RuntimeException('The database did not reject a duplicate payslip for the same employee/month.');
    }

    echo "PayrollCare database integration smoke test passed; synthetic transaction will be rolled back.\n";
} finally {
    $conn->rollback();
    $conn->close();
}
