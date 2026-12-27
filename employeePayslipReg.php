<?php
require_once __DIR__ . '/includes/security.php';
payrollcare_require_hr();

$email = (string)$_SESSION['email'];
$userType = (string)$_SESSION['userType'];
require_once __DIR__ . '/db_connect.php';

$slipid = filter_input(INPUT_GET, 'userID', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$slipid) {
    http_response_code(400);
    exit('Invalid employee identifier.');
}
$checkEmployee = $conn->prepare('SELECT empID FROM employeesinfo WHERE empID = ? LIMIT 1');
$checkEmployee->bind_param('i', $slipid);
$checkEmployee->execute();
$employeeExists = $checkEmployee->get_result()->fetch_assoc();
$checkEmployee->close();
if (!$employeeExists) {
    http_response_code(404);
    exit('Employee not found.');
}

$currentDate = date('Y-m');
$h = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Payroll Care - Employee</title>

    <!-- Custom fonts for this template -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

    <style>
        th,
        td {
            text-wrap: nowrap;
        }
    </style>

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php
        include('./bars/sidebar.php');
        ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php
                include('./bars/navbar.php');
                ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Payslip form</h1>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Salary Generation Form</h6>
                            <a href="./employeeTable.php" class="btn btn-primary">
                                <i class="fas fa-caret-square-left fa-lg"></i>
                                Go back
                            </a>
                        </div>
                        <div class="card-body">

                            <form action="./Controller/payslipController.php" method="POST" id="insertForm">
<?php echo payrollcare_csrf_field(); ?>
                                <?php

                                // Prepare and execute the first query
                                $view1 = "SELECT `empID`, `emp_code`, `full_name`, `dob`, `grade`, `experience` 
                                    FROM `employeesinfo` 
                                    WHERE empID = ?";
                                $stmt1 = mysqli_prepare($conn, $view1);
                                mysqli_stmt_bind_param($stmt1, "i", $slipid);
                                mysqli_stmt_execute($stmt1);
                                $result1 = mysqli_stmt_get_result($stmt1);
                                $row1 = mysqli_fetch_assoc($result1);

                                if (!$row1) {
                                    http_response_code(404);
                                    exit('Employee record was not found.');
                                }
                                $empGrade = (string)$row1['grade'];

                                // Prepare and execute the second query
                                $view2 = "SELECT `grade`, `workingDays`, `workingRate`, `hourlyPayment`, `basicSalary` 
                                    FROM `basicsalaryinfo` 
                                    WHERE grade = ?";
                                $stmt2 = mysqli_prepare($conn, $view2);
                                mysqli_stmt_bind_param($stmt2, "s", $empGrade);
                                mysqli_stmt_execute($stmt2);
                                $result2 = mysqli_stmt_get_result($stmt2);
                                $row2 = mysqli_fetch_assoc($result2);
                                if (!$row2) {
                                    http_response_code(409);
                                    exit('No basic salary configuration exists for this employee grade. Configure the grade before generating a payslip.');
                                }

                                $tax = 'Taxes';
                                $insurance = 'Insurance';

                                // Prepare and execute the fifth query
                                $view5 = "SELECT `dedID`, `deductionTypes`, `rate` 
                                              FROM `deductioninfo` 
                                              WHERE deductionTypes = ?";
                                $stmt5 = mysqli_prepare($conn, $view5);
                                mysqli_stmt_bind_param($stmt5, "s", $tax);
                                mysqli_stmt_execute($stmt5);
                                $result5 = mysqli_stmt_get_result($stmt5);
                                $row5 = mysqli_fetch_assoc($result5);

                                // Prepare and execute the sixth query
                                $view6 = "SELECT `dedID`, `deductionTypes`, `rate` 
                                              FROM `deductioninfo` 
                                              WHERE deductionTypes = ?";
                                $stmt6 = mysqli_prepare($conn, $view6);
                                mysqli_stmt_bind_param($stmt6, "s", $insurance);
                                mysqli_stmt_execute($stmt6);
                                $result6 = mysqli_stmt_get_result($stmt6);
                                $row6 = mysqli_fetch_assoc($result6);
                                if (!$row5 || !$row6) {
                                    http_response_code(409);
                                    exit('Tax and insurance deduction rates must be configured before generating a payslip.');
                                }

                                // Load the employee's current sanction using a parameterized query.
                                // Parametreli sorgu kullanarak çalışanın mevcut yaptırımını yükle.
                                $view7 = "SELECT `amount` FROM `sanctionsinfo` WHERE empID = ? LIMIT 1";
                                $stmt7 = mysqli_prepare($conn, $view7);
                                mysqli_stmt_bind_param($stmt7, "i", $slipid);
                                mysqli_stmt_execute($stmt7);
                                $result7 = mysqli_stmt_get_result($stmt7);
                                $row7 = mysqli_fetch_assoc($result7);

                                ?>
                                <div class="row mb-3">
                                    <div class="col-3 mb-3">
                                        <label class="form-label">Emp Code</label>
                                        <input type="text" class="form-control" name="empCode" value="<?= $h($row1['emp_code']) ?>" readonly>
                                    </div>

                                    <div class="col-9 mb-3">
                                        <label class="form-label">Emp Name</label>
                                        <input type="text" class="form-control" name="empName" value="<?= $h($row1['full_name']) ?>" readonly>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-4">
                                        <label class="form-label">Salary Month</label>
                                        <input type="month" class="form-control" name="salaryMonth" value="<?= $currentDate ?>" required>
                                    </div>

                                    <div class="col-4">
                                        <label class="form-label">Weekly overtime(hours)</label>
                                        <select name="weeklyOvertime" id="weekly_overtime" class="form-control" required>
                                            <option value="0">0</option>
                                            <option value="8">8</option>
                                            <option value="16">16</option>
                                            <option value="20">20</option>
                                        </select>
                                    </div>

                                    <div class="col-4">
                                        <label class="form-label">Hourly payment(FCFA)</label>
                                        <input type="text" class="form-control" id="hourly_payment" name="empHourlypay" value="<?= $h($row2['hourlyPayment']) ?>" readonly>
                                    </div>
                                </div>

                                <h3 class="mb-3 font-weight-bold text-primary">Earnings</h3>

                                <div class="row mb-3">
                                    <div class="col-4">
                                        <label class="form-label">Basic salary(FCFA)</label>
                                        <input type="text" class="form-control" id="basic_salary" name="basicSalary" value="<?= $h($row2['basicSalary']) ?> " required readonly>
                                    </div>

                                    <div class="col-4">
                                        <label class="form-label">Overtime Amount(FCFA)</label>
                                        <input type="text" class="form-control" id="overtime_amount" name="overtimeAmount" value="0" required readonly>
                                    </div>

                                </div>

                                <div class="row mb-3">
                                    <div class="col-4">
                                        <label class="form-label">Total Earnings(FCFA)</label>
                                        <input type="text" class="form-control" id="total_earnings" name="empTotalEarnings" value="0" required readonly>
                                    </div>
                                </div>

                                <h3 class="mb-3 font-weight-bold text-primary">Deductions</h3>

                                <div class="row mb-3">
                                    <div class="col-4">
                                        <label class="form-label">Taxes(FCFA)</label>
                                        <input type="text" class="form-control" id="taxes" name="empTaxes" value="<?= $h(round(((float)$row2['basicSalary'] * (float)$row5['rate']) / 100)) ?> " required readonly>
                                    </div>

                                    <div class="col-4">
                                        <label class="form-label">Insurance(FCFA)</label>
                                        <input type="text" class="form-control" id="insurance" name="empInsurance" value="<?= $h(round(((float)$row2['basicSalary'] * (float)$row6['rate']) / 100)) ?>" required readonly>
                                    </div>

                                    <div class="col-4">
                                        <label class="form-label">Sanctions(FCFA)</label>
                                        <input type="text" class="form-control" id="sanctions" name="empSanctions" value="<?= $h(isset($row7['amount']) ? $row7['amount'] : 0) ?>" required readonly>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-4">
                                        <label class="form-label">Total Deductions(FCFA)</label>
                                        <input type="text" class="form-control" id="total_deductions" name="empTotalDeductions" value="0" required readonly>
                                    </div>


                                </div>

                                <h3 class="mb-3 font-weight-bold text-primary">Net Salary</h3>
                                <div class="row mb-3">
                                    <div class="col-4">
                                        <label class="form-label">Net Salary(FCFA)</label>
                                        <input type="text" class="form-control" id="net_salary" name="empNetSalary" value="0" required readonly>
                                    </div>
                                </div>


                                <div class="form-group">
                                    <input type="hidden" name="empID" value="<?= $h($slipid) ?>">
                                    <input type="hidden" name="basicSalary" value="<?= $h($row2['basicSalary']) ?>">
                                    <input type="submit" name="submit" value="Submit" class="btn btn-primary">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php
            include('./bars/footer.php');
            ?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/datatables-demo.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', (event) => {
            // Function to calculate values
            function calculateValues() {
                const basicSalary = parseFloat(document.getElementById('basic_salary').value) || 0;
                const hourlyPayment = parseFloat(document.getElementById('hourly_payment').value) || 0;
                const weeklyOvertime = parseFloat(document.getElementById('weekly_overtime').value) || 0;
                const taxes = parseFloat(document.getElementById('taxes').value) || 0;
                const insurance = parseFloat(document.getElementById('insurance').value) || 0;
                const sanctions = parseFloat(document.getElementById('sanctions').value) || 0;

                // Calculate overtime amount
                // const overtimeAmount = hourlyPayment * weeklyOvertime * 4;
                // Overtime calculation using switch statement
                let overtimeAmount = 0;
                switch (weeklyOvertime) {
                    case 8:
                        let _8ovBonus = 0.2 * hourlyPayment;
                        let _8hourlySalary = hourlyPayment + _8ovBonus;
                        let _8weeklySalary = weeklyOvertime * _8hourlySalary;
                        let _8monthlySalary = 4 * _8weeklySalary;
                        overtimeAmount = _8monthlySalary;
                        break;
                    case 16:
                        let _81ovBonus = 0.2 * hourlyPayment;
                        let _81hourlySalary = hourlyPayment + _81ovBonus;
                        let _81weeklySalary = (weeklyOvertime / 2) * _81hourlySalary;
                        let _81monthlySalary = 4 * _81weeklySalary;

                        let _16ovBonus = 0.3 * hourlyPayment;
                        let _16hourlySalary = hourlyPayment + _16ovBonus;
                        let _16weeklySalary = (weeklyOvertime / 2) * _16hourlySalary;
                        let _16monthlySalary = 4 * _16weeklySalary;
                        overtimeAmount = _81monthlySalary + _16monthlySalary;
                        break;
                    case 20:
                        let _812ovBonus = 0.2 * hourlyPayment;
                        let _812hourlySalary = hourlyPayment + _812ovBonus;
                        let _812weeklySalary = 8 * _812hourlySalary;
                        let _812monthlySalary = 4 * _812weeklySalary;

                        let _161ovBonus = 0.3 * hourlyPayment;
                        let _161hourlySalary = hourlyPayment + _161ovBonus;
                        let _161weeklySalary = 8 * _161hourlySalary;
                        let _161monthlySalary = 4 * _161weeklySalary;
                        _161monthlySalary = _812monthlySalary + _161monthlySalary;

                        let _20ovBonus = 0.4 * hourlyPayment;
                        let _20hourlySalary = hourlyPayment + _20ovBonus;
                        let _20weeklySalary = (weeklyOvertime / 5) * _20hourlySalary;
                        let _20monthlySalary = 4 * _20weeklySalary;
                        overtimeAmount = _161monthlySalary + _20monthlySalary;
                        break;
                    case 0:
                        overtimeAmount = 0;
                        break;
                    default:
                        overtimeAmount = 0;
                        break;
                }

                // Calculate total earnings
                const totalEarnings = basicSalary + overtimeAmount;

                // Calculate total deductions
                const totalDeductions = taxes + insurance + sanctions;

                // Calculate net salary
                const netSalary = totalEarnings - totalDeductions;

                // Update fields with calculated values
                document.getElementById('overtime_amount').value = overtimeAmount.toFixed(2);
                document.getElementById('total_earnings').value = totalEarnings.toFixed(2);
                document.getElementById('total_deductions').value = totalDeductions.toFixed(2);
                document.getElementById('net_salary').value = netSalary.toFixed(2);
            }

            // Add event listeners to input fields
            document.getElementById('weekly_overtime').addEventListener('change', calculateValues);
            document.getElementById('sanctions').addEventListener('input', calculateValues);

            // Initial calculation
            calculateValues();
        });
    </script>

</body>

</html>