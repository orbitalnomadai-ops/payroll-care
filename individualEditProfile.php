<?php
require_once __DIR__ . '/includes/security.php';
payrollcare_require_employee();

$ownerEmail = (string)$_SESSION['email'];
require_once __DIR__ . '/db_connect.php';

$profileStmt = $conn->prepare('SELECT empID, emp_code, full_name, email, dob, emp_type, grade, experience FROM employeesinfo WHERE email = ? LIMIT 1');
$profileStmt->bind_param('s', $ownerEmail);
$profileStmt->execute();
$profile = $profileStmt->get_result()->fetch_assoc();
$profileStmt->close();
if (!$profile) {
    http_response_code(404);
    exit('Employee profile not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    payrollcare_verify_csrf();
    $name = trim((string)($_POST['empName'] ?? ''));
    $newEmail = filter_var(trim((string)($_POST['empEmail'] ?? '')), FILTER_VALIDATE_EMAIL);
    $dob = (string)($_POST['empDob'] ?? '');
    $experience = filter_var($_POST['empExp'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 80]]);
    $dobValue = DateTime::createFromFormat('!Y-m-d', $dob);
    $dobValid = $dobValue instanceof DateTime && $dobValue->format('Y-m-d') === $dob;

    if ($name === '' || strlen($name) > 100 || !$newEmail || !$dobValid || $experience === false) {
        $_SESSION['message'] = 'Please provide valid name, email, date of birth and experience values.';
        header('Location: individualEditProfile.php');
        exit;
    }

    $duplicateStmt = $conn->prepare('SELECT empID FROM employeesinfo WHERE email = ? AND email <> ? LIMIT 1');
    $duplicateStmt->bind_param('ss', $newEmail, $ownerEmail);
    $duplicateStmt->execute();
    $duplicate = $duplicateStmt->get_result()->fetch_assoc();
    $duplicateStmt->close();
    if ($duplicate) {
        $_SESSION['message'] = 'That email address is already in use.';
        header('Location: individualEditProfile.php');
        exit;
    }

    $employeeId = (int)$profile['empID'];
    $updateStmt = $conn->prepare('UPDATE employeesinfo SET full_name = ?, email = ?, dob = ?, experience = ? WHERE empID = ? AND email = ?');
    $updateStmt->bind_param('sssiis', $name, $newEmail, $dob, $experience, $employeeId, $ownerEmail);
    $updateStmt->execute();
    $updateSucceeded = $updateStmt->affected_rows >= 0;
    $updateStmt->close();

    if ($updateSucceeded) {
        $_SESSION['email'] = $newEmail;
        $_SESSION['message'] = 'Your profile was updated.';
        header('Location: individualProfile.php');
        exit;
    }
    $_SESSION['message'] = 'Your profile could not be updated.';
    header('Location: individualEditProfile.php');
    exit;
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
        include('./bars/empSidebar.php');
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
                    <h1 class="h3 mb-2 text-gray-800">Edit my informations</h1>
                    <!-- <p class="mb-4">DataTables is a third party plugin that is used to generate the demo table below.
                        For more information about DataTables, please visit the <a target="_blank"
                            href="https://datatables.net">official DataTables documentation</a>.</p> -->

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <!-- card header -->
                        <div class="card-header d-flex justify-content-between align-items-center py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Edit Form</h6>
                            <a href="./individualProfile.php" class="btn btn-primary">
                                <i class="fas fa-caret-square-left fa-lg"></i>
                                Go back
                            </a>
                        </div>
                        <!-- End of card header -->

                        <div class="card-body">
                            <?php
                            $row = $profile;
                            if ($row) {
                            ?>
                                <form action="" method="post">
<?php echo payrollcare_csrf_field(); ?>
                                    <div class="row mb-3">
                                        <div class="col">
                                            <label class="form-label">Employee Code</label>
                                            <input type="text" class="form-control" name="empCode" value="<?= htmlspecialchars((string)$row['emp_code'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" readonly>
                                        </div>
                                        <div class="col">
                                            <label class="form-label">Email</label>
                                            <input type="email" class="form-control" name="empEmail" value="<?= htmlspecialchars((string)$row['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Full name</label>
                                        <input type="text" class="form-control" name="empName" value="<?= htmlspecialchars((string)$row['full_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
                                    </div>

                                    <div class="row mb-3">
                                        <div class="col">
                                            <label class="form-label">Date of Birth</label>
                                            <input type="date" class="form-control" name="empDob" value="<?= htmlspecialchars((string)$row['dob'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
                                        </div>
                                        <div class="col">
                                            <label class="form-label">Experience(number of years)</label>
                                            <input type="number" class="form-control" name="empExp" value="<?= htmlspecialchars((string)$row['experience'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" required>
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