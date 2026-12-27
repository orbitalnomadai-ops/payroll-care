<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

if (!class_exists(TCPDF::class)) {
    throw new RuntimeException('Composer did not autoload the TCPDF 7 compatibility facade.');
}

$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetCreator('PayrollCare test');
$pdf->SetTitle('PayrollCare PDF smoke test');
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 12);
$pdf->Cell(0, 10, 'Synthetic PDF smoke test', 0, 1);
$bytes = $pdf->Output('payrollcare-smoke.pdf', 'S');
if (!is_string($bytes) || !str_starts_with($bytes, '%PDF-')) {
    throw new RuntimeException('The PDF engine did not return a valid PDF signature.');
}

echo "PayrollCare Composer PDF smoke test passed.\n";
