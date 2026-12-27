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

$query = "SELECT * FROM `employeesinfo` ORDER BY emp_code DESC limit 1";
   $result = mysqli_query($conn, $query);
   $row = mysqli_fetch_array($result);

   if(empty($row)){
    $lastid = isset($row['emp_code']) ? count($row['emp_code']) : 0;
   }else{
       $lastid = $row['emp_code'];
   }

   if($lastid == " ")
     {
        $empcode = "PC0001";
     }
    else
    {
        $empcode = substr($lastid, 5);
        $empcode = intval($empcode);
        $empcode = "PC000" . ($empcode + 1);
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
                    <h1 class="h3 mb-2 text-gray-800">Employee's Table</h1>
                    <!-- <p class="mb-4">DataTables is a third party plugin that is used to generate the demo table below.
                        For more information about DataTables, please visit the <a target="_blank"
                            href="https://datatables.net">official DataTables documentation</a>.</p> -->

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <!-- Button trigger modal -->
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#staticBackdrop">
                             <i class="fas fa-plus mr-2"></i>New
                            </button>

                            <!-- Modal -->
                            <div class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" 
                            tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-scrollable"   style="max-width: 700px;">
                                <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="staticBackdropLabel">Employee Registration</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form action="./Controller/registerController.php" method="post" id="insertForm">
<?php echo payrollcare_csrf_field(); ?>
                                        <div class="row mb-3">
                                            <div class="col">
                                                <label class="form-label">Emp Code</label>
                                                <input type="text" class="form-control" name="empCode" value="<?php echo $empcode; ?>" readonly>    
                                            </div>
                                            <div class="col">
                                                <label class="form-label">Email</label>
                                                <input type="email" class="form-control" name="empEmail" placeholder="Email" required>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Full name</label>
                                            <input type="text" class="form-control" name="empName" placeholder="Full name" required>
                                         </div>
                                         
                                         <div class="row mb-3">
                                            <div class="col">
                                                <label class="form-label">Date of Birth</label>
                                                <input type="date" class="form-control" name="empDob" placeholder="" required>
                                            </div>
                                            <div class="col">
                                                <label class="form-label">Experience(number of years)</label>
                                                <input type="number" class="form-control" name="empExp" placeholder="" required>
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
                                                    <option value="">Please make a choice</option>
                                                    <?php while($row = mysqli_fetch_array($result)): ;?>    
                                                    <option value="<?php echo payrollcare_escape($row[1]); ?>"><?php echo payrollcare_escape($row[1]); ?></option>
                                                    <?php endwhile; ?>
                                                </select>
                                            </div>
                                            <div class="col">
                                                <label class="form-label">Employee type</label>
                                                <select name="empType" class="form-control" required>
                                                    <option value="">Please make a choice</option>
                                                    <option value="Part-time employee">Part-time employee</option>
                                                    <option value="Intern">Intern</option>
                                                    <option value="Holiday worker">Holiday worker</option>
                                                    <option value="Permanent position">Permanent position</option>
                                                </select>
                                            </div>
                                         </div>

                                         <div class="mb-2">
                                            <label class="form-label">Password</label>
                                            <input type="password" class="form-control" name="empPass" placeholder="Password" required>
                                         </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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
                         if(isset($_SESSION['message'])){
                            echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <strong>' . $_SESSION['message'] .'</strong>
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
                                            <th>Name</th> 
                                            <th>Grade</th> 
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $query = "SELECT `empID`, `emp_code`, `full_name`,`emp_type`, `grade`, `experience`
                                                     FROM `employeesinfo` ORDER BY empID DESC";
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
                                                    <div class="row">
                                                        <div class="col">
                                                            <div class="">
                                                                <a href="employeeEdit.php?userID=<?php echo payrollcare_escape($row['empID']); ?>" class="btn btn-light"><i class="fas fa-edit fa-md" style="color: #74C0FC;"></i></a>
                                                            </div> 
                                                            <div class="">
                                                                <form action="employeeDelete.php" method="post">
<?php echo payrollcare_csrf_field(); ?>
                                                                    <input type="hidden" name="userID" value="<?php echo payrollcare_escape($row['empID']) ?>">
                                                                    <button onclick="return confirm('Are you sure want to delete this record?');" class="btn btn-light"  type="submit"><i class="fas fa-trash fa-md" style="color: #ff1a1a;"></i></button>
                                                                </form> 
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <div class="">
                                                                 <a href="employeePayslipReg.php?userID=<?php echo payrollcare_escape($row['empID']); ?>" class="btn btn-light"><i class="fas fa-money-bill fa-md" style="color: #63E6BE;"></i></a>
                                                            </div>
                                                            <div class="">
                                                                <form action="employeeView.php" method="post">
<?php echo payrollcare_csrf_field(); ?>
                                                                    <input type="hidden" name="userID" value="<?php echo payrollcare_escape($row['empID']) ?>">
                                                                    <button class="btn btn-light"  type="submit"><i class="fas fa-street-view fa-md" style="color: #B197FC;"></i></button>
                                                                </form> 
                                                            </div>
                                                        </div>
                                                            <div class="col">
                                                                 <a href="employeeSanctionsAssign.php?userID=<?php echo payrollcare_escape($row['empID']); ?>" class="btn btn-light"><i class="fas fa-ban fa-md" style="color: #ff0000;"></i></a>
                                                            </div>
                                                    </div>
                                                    
                                                    
                                                </div>
                                                
                                            </td>
                                            <td><?php echo $serial; $serial++; ?></td>
                                            <td><?php echo payrollcare_escape($row['emp_code']); ?></td>
                                            <td><?php echo payrollcare_escape($row['full_name']); ?></td> 
                                            <td><?php echo payrollcare_escape($row['grade']); ?></td> 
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