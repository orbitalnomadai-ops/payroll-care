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

$dedid = filter_input(INPUT_GET, 'userID', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$dedid) { http_response_code(400); exit('Invalid record identifier.'); }

            if ($_SERVER["REQUEST_METHOD"] == "POST") {
    payrollcare_verify_csrf();
                $dedType = $_POST['DedType'];
                $rate = $_POST['rate'];
        
                // Check if email already exists
            // $checkQuery = "SELECT * FROM `deductioninfo` WHERE deductionTypes = ?";
            // $stmt = mysqli_prepare($conn, $checkQuery);
            // mysqli_stmt_bind_param($stmt, "s", $dedType);
            // mysqli_stmt_execute($stmt);
            // mysqli_stmt_store_result($stmt);
            // $rowCount = mysqli_stmt_num_rows($stmt);
            // mysqli_stmt_close($stmt);
        
            // if ($rowCount > 0) {
            //     $_SESSION['message'] = 'Bonus type already exists.';
            //     header('Location: http://localhost/PayrollCare/employeeDedTable.php');
            //     exit();
            // }
            // else
            // {
                $insertQuery = "UPDATE `deductioninfo` 
                                SET `deductionTypes`=?,`rate`=? 
                                WHERE dedID = ?";
                $stmt = mysqli_prepare($conn, $insertQuery);
                mysqli_stmt_bind_param($stmt, "ssi", $dedType, $rate, $dedid);
                $runQuery = mysqli_stmt_execute($stmt);
        
                if ($runQuery) {
                    $_SESSION['message'] = 'Data updated saved.';
                    header('Location: http://localhost/PayrollCare/employeeDedTable.php');
                    exit();
                } else {
                    $error = mysqli_error($conn);
                    $_SESSION['message'] = 'Failed to update data. Error: ' . $error;
                    header('Location: http://localhost/PayrollCare/employeeDedTable.php');
                    exit();
                }
            // }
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
                    <h1 class="h3 mb-2 text-gray-800">Deduction Table</h1>
                    <!-- <p class="mb-4">DataTables is a third party plugin that is used to generate the demo table below.
                        For more information about DataTables, please visit the <a target="_blank"
                            href="https://datatables.net">official DataTables documentation</a>.</p> -->

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Edit Form</h6>
                                <a href="./employeeDedTable.php" class="btn btn-primary">
                                    <i class="fas fa-caret-square-left fa-lg"></i>
                                    Go back
                                </a>
                        </div>
                        <div class="card-body">
                        <?php
                                $view = $conn->prepare('SELECT `dedID`, `deductionTypes`, `rate` FROM `deductioninfo` WHERE dedID = ? LIMIT 1');
                                $view->bind_param('i', $dedid);
                                $view->execute();
                                $result = $view->get_result();
                                while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                                  <form action="" method="post" id="insertForm">
<?php echo payrollcare_csrf_field(); ?>
                                        <div class="mb-3">
                                            <label class="form-label">Deduction Type</label>
                                            <input type="text" class="form-control" name="DedType" value="<?= $h($row['deductionTypes']) ?>" readonly>    
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Rate</label>
                                            <input type="text" class="form-control" name="rate" value="<?= $h($row['rate']) ?>" required>
                                         </div>
                                         
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </div>
                                        
                                    </form>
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