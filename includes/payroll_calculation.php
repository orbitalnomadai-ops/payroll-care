<?php

function payrollcare_calculate_amounts(
    float $basicSalary,
    float $hourlyPayment,
    int $weeklyOvertime,
    float $taxRate,
    float $insuranceRate,
    float $sanctionAmount
): array {
    if ($basicSalary < 0 || $hourlyPayment < 0 || $taxRate < 0 || $taxRate > 100 || $insuranceRate < 0 || $insuranceRate > 100 || $sanctionAmount < 0) {
        throw new InvalidArgumentException('Payroll amounts and rates cannot be negative.');
    }
    if (!in_array($weeklyOvertime, [0, 8, 16, 20], true)) {
        throw new InvalidArgumentException('Unsupported weekly overtime selection.');
    }

    // Reuse the original form's overtime tiers without trusting browser-calculated totals.
    // Tarayıcıda hesaplanan toplam tutarlara güvenmeden özgün formun fazla mesai kademelerini kullan.
    $overtimeMultiplier = 0.0;
    switch ($weeklyOvertime) {
        case 8:
            $overtimeMultiplier = 4 * (8 * 1.2);
            break;
        case 16:
            $overtimeMultiplier = 4 * ((8 * 1.2) + (8 * 1.3));
            break;
        case 20:
            $overtimeMultiplier = 4 * ((8 * 1.2) + (8 * 1.3) + (4 * 1.4));
            break;
    }

    $overtimeAmount = (int)round($hourlyPayment * $overtimeMultiplier);
    $totalEarnings = (int)round($basicSalary + $overtimeAmount);
    $taxAmount = (int)round($basicSalary * $taxRate / 100);
    $insuranceAmount = (int)round($basicSalary * $insuranceRate / 100);
    $sanctionAmount = (int)round($sanctionAmount);
    $totalDeductions = $taxAmount + $insuranceAmount + $sanctionAmount;
    $netAmount = $totalEarnings - $totalDeductions;

    return [
        'overtime_amount' => $overtimeAmount,
        'total_earnings' => $totalEarnings,
        'tax_amount' => $taxAmount,
        'insurance_amount' => $insuranceAmount,
        'sanction_amount' => $sanctionAmount,
        'total_deductions' => $totalDeductions,
        'net_amount' => $netAmount,
    ];
}
