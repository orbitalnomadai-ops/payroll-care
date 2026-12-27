<?php
require_once __DIR__ . '/includes/security.php';
payrollcare_require_employee();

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

    <title>Payroll Care - Employee Pay slip</title>

    <!-- Custom fonts for this template -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">



    <!-- style link -->
    <link rel="stylesheet" href="./css/style.css">
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php
        include('./bars/empSidebar.php');
        ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php
                include("./bars/navbar.php");
                ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Pay slips table</h1>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Generate pay slips</h6>
                            <!-- <a href="./employeeTable.php" class="btn btn-primary">
                                            <i class="fas fa-caret-square-left fa-lg"></i>
                                            Go back
                                    </a>  -->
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

                            <div class="table-responsiveness" style="overflow-x:scroll;">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Tools</th>
                                            <th>SN</th>
                                            <th>Emp Code</th>
                                            <th>Emp Name</th>
                                            <th>Salary Month</th>
                                            <th>Earnings</th>
                                            <th>Deductions</th>
                                            <th>Net Salary</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php

                                        $select = "SELECT * FROM `employeesinfo` WHERE email = ?";
                                        $stmt = mysqli_prepare($conn, $select);
                                        mysqli_stmt_bind_param($stmt, "s", $email);
                                        mysqli_stmt_execute($stmt);
                                        $result = mysqli_stmt_get_result($stmt);

                                        while ($row2 = mysqli_fetch_assoc($result)) {

                                            $empCode = $row2['emp_code'];

                                            $query = "SELECT `id`, `empCode`, `empName`, `salaryMonth`, `totalEarnings`, `totalDeductions`, `netAmount` 
                                            FROM `salaryinfo`
                                            WHERE empCode = ?";
                                            $stmt = mysqli_prepare($conn, $query);
                                            mysqli_stmt_bind_param($stmt, "s", $empCode);
                                            mysqli_stmt_execute($stmt);
                                            $result = mysqli_stmt_get_result($stmt);

                                            if (!$result) {
                                                die('Query execution failed: ' . mysqli_error($conn));
                                            }

                                            $num_rows = mysqli_num_rows($result);

                                            if ($num_rows == 0) {
                                                // echo '<tr><td colspan="7">No Data found</td></tr>';
                                            } else {
                                                $serial = 1;

                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    $salaryMonth = $row['salaryMonth']; // Example date from the database
                                                    $date = new DateTime($salaryMonth);
                                                    $formattedDate = $date->format('F Y'); // Formats to "July 2024"
                                        ?>
                                                    <tr>
                                                        <td>
                                                            <!-- Actions Tools -->
                                                            <div class="d-flex">
                                                                <div class="">
                                                                    <a href="individualPayslipPdf.php?userID=<?php echo payrollcare_escape($row['id']); ?>" class="btn btn-light"><i class="fas fa-download fa-md" style="color: #63E6BE;"></i></a>
                                                                </div>
                                                            </div>

                                                        </td>
                                                        <td><?php echo $serial;
                                                            $serial++; ?></td>
                                                        <td><?php echo payrollcare_escape($row['empCode']); ?></td>
                                                        <td><?php echo payrollcare_escape($row['empName']); ?></td>
                                                        <td><?php echo $formattedDate; ?></td>
                                                        <td><?php echo payrollcare_escape($row['totalEarnings']); ?></td>
                                                        <td><?php echo payrollcare_escape($row['totalDeductions']); ?></td>
                                                        <td><?php echo payrollcare_escape($row['netAmount']); ?></td>
                                                    </tr>
                                        <?php
                                                }
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- DataTales Example -->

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


    <!-- JS Script -->
    <script src="./js/script.js"></script>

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