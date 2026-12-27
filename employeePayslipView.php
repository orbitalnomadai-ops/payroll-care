<?php
require_once __DIR__ . '/includes/security.php';
payrollcare_require_hr();

$email = (string)$_SESSION['email'];
$userType = (string)$_SESSION['userType'];
require_once __DIR__ . '/db_connect.php';

$id = filter_input(INPUT_GET, 'userID', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    http_response_code(400);
    exit('Invalid payslip identifier.');
}
$stmt = $conn->prepare('SELECT id, empCode, empName, salaryMonth, weeklyOvertime, hourlyPayment, basicSalary, overAmount, totalEarnings, taxAmount, insAmount, totalDeductions, netAmount FROM salaryinfo WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$run = $stmt->get_result();
$stmt->close();
if ($run->num_rows !== 1) {
    http_response_code(404);
    exit('Payslip not found.');
}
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

    <title>Payroll Care - Pay slips</title>

   <!-- Custom fonts for this template -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

    <style>
         th, td{ text-wrap: nowrap;}
    </style>

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php
        include ('./bars/sidebar.php');
        ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php
                    include ('./bars/navbar.php');
                ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Employee Pay Slip</h1>
                    <!-- <p class="mb-4">DataTables is a third party plugin that is used to generate the demo table below.
                        For more information about DataTables, please visit the <a target="_blank"
                            href="https://datatables.net">official DataTables documentation</a>.</p> -->

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        
                        <div class="card-header d-flex justify-content-between align-items-center py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Print pay slip</h6>
                            </div>
                        
                        <div class="card-body">
                            <?php
                                while($row = mysqli_fetch_assoc($run)){
?>
                            <h4 class="mb-3 font-weight-bold text-primary">Employee Information</h4>

                            <div class="row mb-1">
                                            <div class="col-4 mb-1">
                                                <label class="form-label">Employee Code</label></div>

                                            <div class="col-8 mb-1">
                                                <label class="form-label"><?= $h($row['empCode']) ?></label>
                                            </div>
                            </div>  

                            <div class="row mb-1">
                                            <div class="col-4 mb-2">
                                                <label class="form-label">Employee Name</label></div>

                                            <div class="col-8 mb-2">
                                                <label class="form-label"><?= $h($row['empName']) ?></label>
                                            </div>
                            </div>   
                            
                            <h4 class="mb-3 font-weight-bold text-primary">Basic Salary Information</h4>

                            <div class="row mb-1">
                                            <div class="col-4 mb-2">
                                                <label class="form-label">Salary Month</label></div>

                                            <div class="col-8 mb-2">
                                                <label class="form-label"><?= $h($row['salaryMonth']) ?></label>
                                            </div>
                            </div>

                            <div class="row mb-1">
                                            <div class="col-4 mb-2">
                                                <label class="form-label">Weekly Overtime</label></div>

                                            <div class="col-8 mb-2">
                                                <label class="form-label"><?= $h($row['weeklyOvertime']) ?> hours</label>
                                            </div>
                            </div>

                            <div class="row mb-3">
                                            <div class="col-4 mb-2">
                                                <label class="form-label">Hourly Payment</label></div>

                                            <div class="col-8 mb-2">
                                                <label class="form-label"><?= $h($row['hourlyPayment']) ?> FCFA</label>
                                            </div>
                            </div>

                            <h4 class="mb-3 font-weight-bold text-primary">Earnings</h4>

                            <div class="row mb-1">
                                            <div class="col-4 mb-2">
                                                <label class="form-label">Basic Salary</label></div>

                                            <div class="col-8 mb-2">
                                                <label class="form-label"><?= $h($row['basicSalary']) ?> FCFA</label>
                                            </div>
                            </div>

                            <div class="row mb-1">
                                            <div class="col-4 mb-2">
                                                <label class="form-label">Overtime Amount</label></div>

                                            <div class="col-8 mb-2">
                                                <label class="form-label"><?= $h($row['overAmount']) ?> FCFA</label>
                                            </div>
                            </div> 

                            <div class="row mb-3">
                                            <div class="col-4 mb-2">
                                                <label class="form-label">Total Earnings</label></div>

                                            <div class="col-8 mb-2">
                                                <label class="form-label"><?= $h($row['totalEarnings']) ?> FCFA</label>
                                            </div>
                            </div>

                            <h4 class="mb-3 font-weight-bold text-primary">Deductions</h4>
                            
                            <div class="row mb-1">
                                            <div class="col-4 mb-2">
                                                <label class="form-label">Tax Amount</label></div>

                                            <div class="col-8 mb-2">
                                                <label class="form-label"><?= $h($row['taxAmount']) ?> FCFA</label>
                                            </div>
                            </div>
                            
                            <div class="row mb-1">
                                            <div class="col-4 mb-2">
                                                <label class="form-label">Insurance Amount</label></div>

                                            <div class="col-8 mb-2">
                                                <label class="form-label"><?= $h($row['insAmount']) ?> FCFA</label>
                                            </div>
                            </div>
                            
                            <div class="row mb-3">
                                            <div class="col-4 mb-2">
                                                <label class="form-label">Total Deductions</label></div>

                                            <div class="col-8 mb-2">
                                                <label class="form-label"><?= $h($row['totalDeductions']) ?> FCFA</label>
                                            </div>
                            </div>

                            <h4 class="mb-3 font-weight-bold text-primary">Net Salary</h4>

                            <div class="row mb-3">
                                            <div class="col-4 mb-2">
                                                <label class="form-label">Net Amount</label></div>

                                            <div class="col-8 mb-2">
                                                <label class="form-label"><?= $h($row['netAmount']) ?> FCFA</label>
                                            </div>
                            </div>


                                 
                        </div>

                        <div class="card-footer">
                                <a href="./employeePayslipPdf.php?userID=<?= (int)$row['id'] ?>" class="btn btn-primary btn-block">Print</a>
                        </div>
                        <?php
                                }
                            ?> 
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php
                include ('./bars/footer.php');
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

</body>

</html>