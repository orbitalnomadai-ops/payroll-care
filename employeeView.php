<?php
require_once __DIR__ . '/includes/security.php';
payrollcare_require_hr();
payrollcare_require_post();
require_once __DIR__ . '/db_connect.php';

$empid = filter_input(INPUT_POST, 'userID', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$empid) {
    http_response_code(400);
    exit('Invalid employee identifier.');
}
$view = $conn->prepare('SELECT `empID`, `emp_code`, `full_name`, `email`, `dob`, `emp_type`, `grade`, `experience` FROM `employeesinfo` WHERE empID = ? LIMIT 1');
$view->bind_param('i', $empid);
$view->execute();
$result = $view->get_result();
if ($result->num_rows !== 1) {
    http_response_code(404);
    exit('Employee not found.');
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

    <title>Payroll Care - Employees</title>


    <!-- Custom fonts for this template -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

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
                    <h1 class="h3 mb-2 text-gray-800">View Employee</h1>
                    
                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Employee Information</h6>
                                <a href="./employeeTable.php" class="btn btn-primary">
                                        <i class="fas fa-caret-square-left fa-lg"></i>
                                        Go back
                                </a> 
                        </div>
                        <div class="card-body">
                            <?php
                                while ($row = $result->fetch_assoc()) {
                            ?>
                            <div id="employeeDetails">

                                        <div class="row mb-3">
                                            <div class="col">
                                                <label class="form-label">Employee Code</label>
                                                <input type="text" class="form-control" name="empCode" value="<?= $h($row['emp_code']) ?>" readonly>    
                                            </div>
                                            <div class="col">
                                                <label class="form-label">Email</label>
                                                <input type="email" class="form-control" name="empEmail" value="<?= $h($row['email']) ?>" readonly>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Full name</label>
                                            <input type="text" class="form-control" name="empName" value="<?= $h($row['full_name']) ?>" readonly>
                                         </div>
                                         
                                         <div class="row mb-3">
                                            <div class="col">
                                                <label class="form-label">Date of Birth(yy-mm-dd)</label>
                                                <input type="text" class="form-control" name="empDob" value="<?= $h($row['dob']) ?>" readonly>
                                            </div>
                                            <div class="col">
                                                <label class="form-label">Experience(number of years)</label>
                                                <input type="text" class="form-control" name="empExp" value="<?= $h($row['experience']) ?>" readonly>
                                            </div>
                                         </div>

                                         <div class="row mb-3">
                                            <div class="col">
                                                <label class="form-label">Grade</label>
                                                <input type="text" class="form-control" name="empGrade" value="<?= $h($row['grade']) ?>" readonly>
                                            </div>
                                            <div class="col">
                                                <label class="form-label">Employee type</label>
                                                <input type="text" class="form-control" name="empType" value="<?= $h($row['emp_type']) ?>" readonly>
                                            </div>
                                         </div>
                                        
                            </div>
                            <?php } ?>
                        </div>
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