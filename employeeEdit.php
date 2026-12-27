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

$empid = filter_input(INPUT_GET, 'userID', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$empid) { http_response_code(400); exit('Invalid record identifier.'); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    payrollcare_verify_csrf();

    // Validate and sanitize user inputs
    $code = $_POST['empCode'];
    $name = $_POST['empName'];
    $email = $_POST['empEmail'];
    $dob = $_POST['empDob'];
    $exp = $_POST['empExp'];
    $grade = $_POST['empGrade'];
    $type = $_POST['empType'];

    // Check if email already exists
    // $checkQuery = "SELECT * FROM `employeesinfo` WHERE email = ?";
    // $stmt = mysqli_prepare($conn, $checkQuery);
    // mysqli_stmt_bind_param($stmt, "s", $email);
    // mysqli_stmt_execute($stmt);
    // mysqli_stmt_store_result($stmt);
    // $rowCount = mysqli_stmt_num_rows($stmt);
    // mysqli_stmt_close($stmt);

    // if ($rowCount > 0) {
    //     $_SESSION['message'] = 'User already exists.';
    //     header('Location: http://localhost/PayrollCare/employeeTable.php');
    //     exit();
    // } else {
    // Update user using prepared statement
    $updateQuery = "UPDATE `employeesinfo` 
                        SET `full_name`=?,`email`=?,`dob`=?,`emp_type`=?,`grade`=?,`experience`=? 
                        WHERE empID = ?";

    $stmt = mysqli_prepare($conn, $updateQuery);
    mysqli_stmt_bind_param($stmt, "ssssssi", $name, $email, $dob, $type, $grade, $exp, $empid);
    $runQuery = mysqli_stmt_execute($stmt);

    if ($runQuery) {
        $_SESSION['message'] = 'Data successfully updated.';
        header('Location: http://localhost/PayrollCare/employeeTable.php');
        exit();
    } else {
        $error = mysqli_error($conn);
        $_SESSION['message'] = 'Failed to update data. Error: ' . $error;
        header('Location: http://localhost/PayrollCare/employeeTable.php');
        exit();
    }
}

// }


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
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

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
                    <h1 class="h3 mb-2 text-gray-800">Edit Employee</h1>
                    <!-- <p class="mb-4">DataTables is a third party plugin that is used to generate the demo table below.
                        For more information about DataTables, please visit the <a target="_blank"
                            href="https://datatables.net">official DataTables documentation</a>.</p> -->

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <!-- card header -->
                        <div class="card-header d-flex justify-content-between align-items-center py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Edit Form</h6>
                            <a href="./employeeTable.php" class="btn btn-primary">
                                <i class="fas fa-caret-square-left fa-lg"></i>
                                Go back
                            </a>
                        </div>
                        <!-- End of card header -->

                        <div class="card-body">
                            <?php
                            $view = $conn->prepare('SELECT `empID`, `emp_code`, `full_name`, `email`, `dob`, `emp_type`, `grade`, `experience` FROM `employeesinfo` WHERE empID = ? LIMIT 1');
                            $view->bind_param('i', $empid);
                            $view->execute();
                            $result = $view->get_result();
                            while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                                <form action="" method="post">
<?php echo payrollcare_csrf_field(); ?>
                                    <div class="row mb-3">
                                        <div class="col">
                                            <label class="form-label">Employee Code</label>
                                            <input type="text" class="form-control" name="empCode" value="<?= $h($row['emp_code']) ?>" readonly>
                                        </div>
                                        <div class="col">
                                            <label class="form-label">Email</label>
                                            <input type="email" class="form-control" name="empEmail" value="<?= $h($row['email']) ?>" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Full name</label>
                                        <input type="text" class="form-control" name="empName" value="<?= $h($row['full_name']) ?>" required>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col">
                                            <label class="form-label">Date of Birth</label>
                                            <input type="date" class="form-control" name="empDob" value="<?= $h($row['dob']) ?>" required>
                                        </div>
                                        <div class="col">
                                            <label class="form-label">Experience(number of years)</label>
                                            <input type="number" class="form-control" name="empExp" value="<?= $h($row['experience']) ?>" required>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col">
                                            <label class="form-label">Grade</label>
                                            <?php
                                            // require '../../../controller/dbconn.php';
                                            $sql = "SELECT * FROM `basicsalaryinfo`";
                                            $result = mysqli_query($conn, $sql);

                                            ?>
                                            <select name="empGrade" class="form-control" required>
                                                <option value="<?= $h($row['grade']) ?>"><?= $h($row['grade']) ?></option>

                                                <?php while ($row2 = mysqli_fetch_array($result)) :; ?>
                                                    <option value="<?php echo payrollcare_escape($row2[1]); ?>"><?php echo payrollcare_escape($row2[1]); ?></option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                        <div class="col">
                                            <label class="form-label">Employee type</label>
                                            <select name="empType" class="form-control" required>
                                                <option value="<?= $h($row['emp_type']) ?>"><?= $h($row['emp_type']) ?></option>
                                                <option value="Part-time employee">Part-time employee</option>
                                                <option value="Intern">Intern</option>
                                                <option value="Holiday worker">Holiday worker</option>
                                                <option value="Permanent position">Permanent position</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </form>
                            <?php }
                            // }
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