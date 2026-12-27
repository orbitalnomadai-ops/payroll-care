<?php
require_once __DIR__ . '/../includes/payroll_calculation.php';

$expected = [
    0 => 0,
    8 => 3840,
    16 => 8000,
    20 => 10240,
];
foreach ($expected as $hours => $overtime) {
    $result = payrollcare_calculate_amounts(100000, 100, $hours, 10, 5, 500);
    if ($result['overtime_amount'] !== $overtime) {
        throw new RuntimeException("Overtime test failed for {$hours} hours.");
    }
    if ($result['total_earnings'] !== 100000 + $overtime || $result['tax_amount'] !== 10000 || $result['insurance_amount'] !== 5000 || $result['sanction_amount'] !== 500 || $result['total_deductions'] !== 15500 || $result['net_amount'] !== 84500 + $overtime) {
        throw new RuntimeException("Payroll totals test failed for {$hours} hours.");
    }
}
try {
    payrollcare_calculate_amounts(100000, 100, 12, 10, 5, 500);
    throw new RuntimeException('Unsupported overtime hours were not rejected.');
} catch (InvalidArgumentException $expectedException) {
}
try {
    payrollcare_calculate_amounts(100000, 100, 8, 120, 5, 500);
    throw new RuntimeException('An invalid deduction rate was not rejected.');
} catch (InvalidArgumentException $expectedException) {
}
echo "Payroll calculation tests passed for 0, 8, 16 and 20 overtime hours, including invalid input checks.\n";
