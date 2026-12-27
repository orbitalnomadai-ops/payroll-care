<?php
require_once __DIR__ . '/includes/security.php';
payrollcare_require_hr();
require_once __DIR__ . '/vendor/autoload.php';

if (!isset($_SESSION['email'])) {
    header('Location: http://localhost/PayrollCare/login.php');
    exit();
}

$email = $_SESSION['email'];
$userType = $_SESSION['userType'];

require_once __DIR__ . '/db_connect.php';

class MYPDF extends TCPDF {
    public function Header() {
        $this->SetFont('helvetica', 'B', 20);
        $this->Cell(0, 15, 'Pay Slips Report', 0, false, 'C', 0, '', 0, false, 'M', 'M');
    }
}

$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Payroll Care');
$pdf->SetTitle('Pay Slips Report');
$pdf->SetSubject('Pay Slips');
$pdf->SetKeywords('TCPDF, PDF, pay slips, report');

$pdf->setPrintHeader(true);
$pdf->setPrintFooter(false);
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

$pdf->AddPage();

$html = '<table border="1" cellpadding="5">
            <thead>
                <tr>
                    <th>SN</th>
                    <th>Emp Code</th>
                    <th>Emp Name</th>
                    <th>Salary Month</th>
                    <th>Earnings</th>
                    <th>Deductions</th>
                    <th>Net Salary</th>
                </tr>
            </thead>
            <tbody>';

// Search input is treated as data and always bound as a prepared-statement parameter.
$searchQuery = trim((string)($_GET['search'] ?? ''));
if (strlen($searchQuery) > 100) {
    $searchQuery = substr($searchQuery, 0, 100);
}
if ($searchQuery !== '') {
    $like = '%' . $searchQuery . '%';
    $stmt = $conn->prepare('SELECT id, empCode, empName, salaryMonth, totalEarnings, totalDeductions, netAmount FROM salaryinfo WHERE empName LIKE ? OR salaryMonth LIKE ? ORDER BY id DESC');
    $stmt->bind_param('ss', $like, $like);
} else {
    $stmt = $conn->prepare('SELECT id, empCode, empName, salaryMonth, totalEarnings, totalDeductions, netAmount FROM salaryinfo ORDER BY id DESC');
}
$stmt->execute();
$result = $stmt->get_result();

$serial = 1;
while ($row = $result->fetch_assoc()) {
    $salaryMonth = (string)$row['salaryMonth'];
    $date = DateTime::createFromFormat('!Y-m-d', $salaryMonth) ?: DateTime::createFromFormat('!Y-m', $salaryMonth);
    $formattedDate = $date ? $date->format('F Y') : 'Invalid month';

    $html .= '<tr>
                <td>' . $serial++ . '</td>
                <td>' . htmlspecialchars((string)$row['empCode'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</td>
                <td>' . htmlspecialchars((string)$row['empName'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</td>
                <td>' . htmlspecialchars($formattedDate, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</td>
                <td>' . htmlspecialchars((string)$row['totalEarnings'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</td>
                <td>' . htmlspecialchars((string)$row['totalDeductions'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</td>
                <td>' . htmlspecialchars((string)$row['netAmount'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</td>
              </tr>';
}

$html .= '</tbody></table>';

$pdf->writeHTML($html, true, false, true, false, '');

$stmt->close();

$pdf->Output('pay_slips_report.pdf', 'D');
?>
