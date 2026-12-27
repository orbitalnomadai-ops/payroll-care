<?php
require_once __DIR__ . '/includes/security.php';
payrollcare_require_hr();

// Check if the user is logged in
if (!isset($_SESSION['email'])) {
    header('Location: http://localhost/PayrollCare/login.php');
    exit();
}

// Display the dashboard for the logged-in user
$email = $_SESSION['email'];
$userType = $_SESSION['userType'];

require("./bars/security.php");

require_once __DIR__ . '/db_connect.php';
$h = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

$salid = filter_input(INPUT_GET, 'userID', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$salid) { http_response_code(400); exit('Invalid record identifier.'); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    payrollcare_verify_csrf();
    $grade = trim((string)($_POST['empGrade'] ?? ''));
    $workingDays = filter_var($_POST['empWorkdays'] ?? null, FILTER_VALIDATE_INT);
    $workingRate = filter_var($_POST['empWorkrate'] ?? null, FILTER_VALIDATE_INT);
    $hourlyPayment = filter_var($_POST['empHourlypay'] ?? null, FILTER_VALIDATE_INT);

    if ($grade === '' || strlen($grade) > 100 || $workingDays === false || $workingDays < 1 || $workingDays > 31 || $workingRate === false || $workingRate < 1 || $workingRate > 24 || $hourlyPayment === false || $hourlyPayment < 0) {
        http_response_code(422);
        exit('Please provide a valid grade, working schedule and hourly payment.');
    }

    // Derive totals on the server instead of accepting browser-calculated amounts.
    // Tarayıcıda hesaplanan tutarları kabul etmek yerine toplamları sunucuda hesapla.
    $totalWH = $workingDays * $workingRate;
    $basicSalary = $totalWH * $hourlyPayment;

    $sql = "UPDATE `basicsalaryinfo` SET `grade`=?,`workingDays`=?,`workingRate`=?,`hourlyPayment`=?,`totalWH`=?,`basicSalary`=? WHERE salID = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "siiiiii", $grade, $workingDays, $workingRate, $hourlyPayment, $totalWH, $basicSalary, $salid);
    $runQuery = mysqli_stmt_execute($stmt);

    if ($runQuery) {
        $_SESSION['message'] = 'Data updated saved.';
        header('Location: http://localhost/PayrollCare/employeeBasicsalary.php');
        exit();
    } else {
        $error = mysqli_error($conn);
        $_SESSION['message'] = 'Failed to update data. Error: ' . $error;
        header('Location: http://localhost/PayrollCare/employeeBasicsalary.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Payroll Care - Earnings</title>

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
                    <h1 class="h3 mb-2 text-gray-800">Basic Salary Table</h1>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Edit Form</h6>
                            <a href="./employeeBasicsalary.php" class="btn btn-primary">
                                <i class="fas fa-caret-square-left fa-lg"></i>
                                Go back
                            </a>
                        </div>
                        <div class="card-body">
                            <?php
                            $view = $conn->prepare('SELECT `salID`, `grade`, `workingDays`, `workingRate`, `hourlyPayment`, `totalWH`, `basicSalary` FROM `basicsalaryinfo` WHERE salID = ? LIMIT 1');
                            $view->bind_param('i', $salid);
                            $view->execute();
                            $result = $view->get_result();
                            while ($row = $result->fetch_assoc()) {
                            ?>
                                <form action="" method="POST" id="insertForm">
<?php echo payrollcare_csrf_field(); ?>
                                    <div class="mb-3">
                                        <label class="form-label">Grade</label>
                                        <input type="text" class="form-control" name="empGrade" value="<?= $h($row['grade']) ?>" required>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-3">
                                            <label class="form-label">Working Days</label>
                                            <input type="number" class="form-control" id="workingDays" name="empWorkdays" value="<?= $h($row['workingDays']) ?>" required>
                                        </div>
                                        <div class="col-5">
                                            <label class="form-label">Working rate(hours/day)</label>
                                            <input type="number" class="form-control" id="workingRate" name="empWorkrate" value="<?= $h($row['workingRate']) ?>" required>
                                        </div>
                                        <div class="col-3">
                                            <label class="form-label">Hourly payment</label>
                                            <input type="number" class="form-control" id="hourlyPayment" name="empHourlypay" value="<?= $h($row['hourlyPayment']) ?>" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col-4">
                                            <label class="form-label">Total working hours</label>
                                            <input type="text" class="form-control" id="totalWH" name="emptotalWH" value="<?= $h($row['totalWH']) ?>" required readonly>
                                        </div>
                                        <div class="col-8">
                                            <label class="form-label">Basic salary(FCFA)</label>
                                            <input type="text" class="form-control" id="basicSalary" name="empBasicsalary" value="<?= $h($row['basicSalary']) ?>" required readonly>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </form>
                            <?php
                            }
                            ?>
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

    <!-- JS Script to generate basic salary automatically -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const workingDaysInput = document.getElementById('workingDays');
            const workingRateInput = document.getElementById('workingRate');
            const hourlyPaymentInput = document.getElementById('hourlyPayment');

            function calculateSalary() {
                const workingDays = parseInt(workingDaysInput.value) || 0;
                const workingRate = parseInt(workingRateInput.value) || 0;
                const hourlyPayment = parseInt(hourlyPaymentInput.value) || 0;

                const totalWH = workingDays * workingRate;
                const basicSalary = totalWH * hourlyPayment;

                document.getElementById('totalWH').value = totalWH;
                document.getElementById('basicSalary').value = basicSalary;
            }

            workingDaysInput.addEventListener('input', calculateSalary);
            workingRateInput.addEventListener('input', calculateSalary);
            hourlyPaymentInput.addEventListener('input', calculateSalary);
        });
    </script>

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

</body>

</html>