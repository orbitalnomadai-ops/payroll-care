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
                        <div class="card-header py-3">
                            <!-- Button trigger modal -->
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#staticBackdrop">
                                <i class="fas fa-plus mr-2"></i>New
                            </button>

                            <!-- Modal -->
                            <div class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-scrollable" style="max-width: 600px;">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="staticBackdropLabel">Add Basic Salary</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="./Controller/basicSalaryController.php" method="POST" id="insertForm">
<?php echo payrollcare_csrf_field(); ?>
                                                <div class="mb-3">
                                                    <label class="form-label">Grade</label>
                                                    <input type="text" class="form-control" name="empGrade" placeholder="Grade" required>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-3">
                                                        <label class="form-label">Working Days</label>
                                                        <input type="number" class="form-control" id="workingDays" name="empWorkdays" placeholder="">
                                                    </div>
                                                    <div class="col-5">
                                                        <label class="form-label">Working rate(hours/day)</label>
                                                        <input type="number" class="form-control" id="workingRate" name="empWorkrate" placeholder="" required>
                                                    </div>
                                                    <div class="col-3">
                                                        <label class="form-label">Hourly payment</label>
                                                        <input type="number" class="form-control" id="hourlyPayment" name="empHourlypay" placeholder="" required>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-4">
                                                        <label class="form-label">Total working hours</label>
                                                        <input type="text" class="form-control" id="totalWH" name="emptotalWH" required readonly>
                                                    </div>
                                                    <div class="col-8">
                                                        <label class="form-label">Basic salary(FCFA)</label>
                                                        <input type="text" class="form-control" id="basicSalary" name="empBasicsalary" required readonly>
                                                    </div>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary">Save</button>
                                                </div>

                                            </form>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php
                            if (isset($_SESSION['message'])) {
                                echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <strong>' . $_SESSION['message'] . '</strong>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>';
                                unset($_SESSION['message']); // Clear the session variable

                            }
                            ?>
                            <div class="" style="overflow-x: auto;">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Tools</th>
                                            <th>SN</th>
                                            <th>Grade</th>
                                            <th>Working Days</th>
                                            <th>Working rate(hours/day)</th>
                                            <th>Hourly payment(FCFA)</th>
                                            <th>Total working hours</th>
                                            <th>Basic salary(FCFA)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $query = "SELECT `salID`, `grade`, `workingDays`, `workingRate`, `hourlyPayment`, `totalWH`, `basicSalary` 
                                                      FROM `basicsalaryinfo` ORDER BY salID DESC";
                                        $result = mysqli_query($conn, $query);
                                        if (!$result) {
                                            die('Query execution failed: ' . mysqli_error($conn));
                                        }
                                        $num_rows = mysqli_num_rows($result);

                                        if ($num_rows == 0) {
                                            // echo '<tr><td colspan="7">No Data found</td></tr>';
                                        } else {
                                            $serial = 1;

                                            while ($row = mysqli_fetch_assoc($result)) {
                                        ?>
                                                <tr>
                                                    <td>
                                                        <!-- Actions Tools -->
                                                        <div class="d-flex">
                                                            <div class="">
                                                                <a href="employeeBasicsalaryEdit.php?userID=<?php echo payrollcare_escape($row['salID']); ?>" class="btn btn-light"><i class="fas fa-edit fa-sm" style="color: #74C0FC;"></i></a>
                                                            </div>
                                                            <div class="">
                                                                <form action="employeeBasicsalaryDelete.php" method="post">
<?php echo payrollcare_csrf_field(); ?>
                                                                    <input type="hidden" name="userID" value="<?php echo payrollcare_escape($row['salID']) ?>">
                                                                    <button onclick="return confirm('Are you sure want to delete this record?');" class="btn btn-light" type="submit"><i class="fas fa-trash fa-sm" style="color: #ff1a1a;"></i></button>
                                                                </form>
                                                            </div>
                                                        </div>

                                                    </td>
                                                    <td><?php echo $serial;
                                                        $serial++; ?></td>
                                                    <td><?php echo payrollcare_escape($row['grade']); ?></td>
                                                    <td><?php echo payrollcare_escape($row['workingDays']); ?></td>
                                                    <td><?php echo payrollcare_escape($row['workingRate']); ?></td>
                                                    <td><?php echo payrollcare_escape($row['hourlyPayment']); ?></td>
                                                    <td><?php echo payrollcare_escape($row['totalWH']); ?></td>
                                                    <td><?php echo payrollcare_escape($row['basicSalary']); ?></td>
                                                </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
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