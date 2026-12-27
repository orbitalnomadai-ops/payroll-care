<?php
require_once __DIR__ . '/includes/security.php';
payrollcare_require_employee();

    // Display the dashboard for the logged-in user
    $email = $_SESSION['email'];
    $userType = $_SESSION['userType'];

    require("./bars/security.php");

    require_once __DIR__ . '/db_connect.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    payrollcare_verify_csrf();
    $oldPass = (string)($_POST['oldPass'] ?? '');
    $newPass = (string)($_POST['newPass'] ?? '');
    $confPass = (string)($_POST['confPass'] ?? '');

    if ($newPass !== $confPass) {
        $_SESSION['message'] = 'New Password and Confirm Password do not match.';
    } elseif (strlen($newPass) < 10) {
        $_SESSION['message'] = 'Choose a password with at least 10 characters.';
    } else {
        $select = $conn->prepare('SELECT password FROM `employeesinfo` WHERE email = ? LIMIT 1');
        $select->bind_param('s', $email);
        $select->execute();
        $account = $select->get_result()->fetch_assoc();
        $select->close();

        if (!$account || !password_verify($oldPass, (string)$account['password'])) {
            $_SESSION['message'] = 'Old Password does not match.';
        } else {
            $hashedPassword = password_hash($newPass, PASSWORD_DEFAULT);
            $update = $conn->prepare('UPDATE `employeesinfo` SET password = ? WHERE email = ?');
            $update->bind_param('ss', $hashedPassword, $email);
            $update->execute();
            $changed = $update->affected_rows;
            $update->close();
            $_SESSION['message'] = ($changed > 0) ? 'Password updated successfully.' : 'Password update failed.';
            if ($changed > 0) {
                session_regenerate_id(true);
            }
        }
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

    <title>Payroll Care - Settings</title>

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
        include ('./bars/empSidebar.php');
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
                    <h1 class="h3 mb-2 text-gray-800">Settings</h1>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center py-3">
                                        <h6 class="m-0 font-weight-bold text-primary">Change Password</h6>
                        </div>
                        <div class="card-body">
                            <?php
                            if(isset($_SESSION['message'])){
                            echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <strong>' . htmlspecialchars((string)$_SESSION['message'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') .'</strong>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>';
                                unset($_SESSION['message']); // Clear the session variable
                                
                                }
                            ?>

                            <form action="" method="post" id="insertForm">
<?php echo payrollcare_csrf_field(); ?>
                                <div class="row">
                                    <div class="col-3">
                                        <div class="mb-3">
                                                <label class="form-label">Old Password</label>
                                                <input type="password" class="form-control" name="oldPass"  required>
                                            </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">
                                        <div class="mb-2">
                                                <label class="form-label">New Password</label>
                                                <input type="password" class="form-control" name="newPass" required>
                                            </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">
                                        <div class="mb-2">
                                                <label class="form-label">Confirm Password</label>
                                                <input type="password" class="form-control" name="confPass" required>
                                            </div>
                                    </div>
                                </div>
                                            
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Update</button>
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