<?php
require_once __DIR__ . '/../vendor/autoload.php';

function payrollcare_output_payslip(array $row): void
{
    $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8');
    $pdf->SetCreator('PayrollCare');
    $pdf->SetTitle('Employee payslip');
    $pdf->SetMargins(10, 10, 10, true);
    $pdf->AddPage();
    $logoPath = __DIR__ . '/../img/logo.png';
    if (is_file($logoPath)) {
        $pdf->Image($logoPath, 10, 10, 25);
    }
    $pdf->SetFont('helvetica', 'B', 16);
    $pdf->Cell(0, 12, 'PayrollCare - Payslip', 0, 1, 'C');
    $pdf->Ln(12);
    $month = (string)($row['salaryMonth'] ?? '');
    $date = strtotime($month);
    $formattedMonth = $date ? date('F Y', $date) : $month;
    $fields = [
        'Employee code' => 'empCode', 'Employee name' => 'empName',
        'Salary month' => null, 'Weekly overtime' => 'weeklyOvertime',
        'Hourly payment (FCFA)' => 'hourlyPayment', 'Basic salary (FCFA)' => 'basicSalary',
        'Overtime amount (FCFA)' => 'overAmount', 'Total earnings (FCFA)' => 'totalEarnings',
        'Tax deduction (FCFA)' => 'taxAmount', 'Insurance deduction (FCFA)' => 'insAmount',
        'Sanctions (FCFA)' => 'sanAmount', 'Total deductions (FCFA)' => 'totalDeductions',
        'Net salary (FCFA)' => 'netAmount'
    ];
    $pdf->SetFont('helvetica', '', 11);
    foreach ($fields as $label => $key) {
        $value = $key === null ? $formattedMonth : (string)($row[$key] ?? '');
        $pdf->Cell(65, 8, $label, 1, 0, 'L');
        $pdf->Cell(0, 8, $value, 1, 1, 'L');
    }
    $safeCode = preg_replace('/[^A-Za-z0-9_-]/', '_', (string)($row['empCode'] ?? 'employee'));
    $safeMonth = preg_replace('/[^A-Za-z0-9_-]/', '_', $formattedMonth);
    $pdf->Output($safeCode . '_' . $safeMonth . '_payslip.pdf', 'I');
}
