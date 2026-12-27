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

    <title>Payroll Care - Sanctions</title>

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
                    <h1 class="h3 mb-2 text-gray-800">Sanction's Table</h1>
                    <!-- <p class="mb-4">DataTables is a third party plugin that is used to generate the demo table below.
                        For more information about DataTables, please visit the <a target="_blank"
                            href="https://datatables.net">official DataTables documentation</a>.</p> -->

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center  py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Generate sanction report</h6>
                            <button class="btn btn-primary" id="print"><i class="fa fa-print"></i> Print</button>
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
                            <div class="table-responsiveness" id="printable">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                             <th>SN</th>
                                            <th>Emp Code</th>
                                            <th>Name</th>
                                            <th>Description</th>
                                            <th>Amount</th>
                                            <th>Month-year</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $query = "SELECT `sanID`, `emp_code`, `full_name`, `description`, `amount`,`sanctionMonthYear`,`status`, `empID` 
                                                    FROM `sanctionsinfo` ORDER BY sanID DESC";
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
                                                     <td><?php echo $serial;
                                                        $serial++; ?></td>
                                                    <td><?php echo payrollcare_escape($row['emp_code']); ?></td>
                                                    <td><?php echo payrollcare_escape($row['full_name']); ?></td>
                                                    <td style="text-wrap:balance;"><?php echo payrollcare_escape($row['description']); ?></td>
                                                    <td><?php echo payrollcare_escape($row['amount']); ?></td>
                                                    <td><?php echo payrollcare_escape($row['sanctionMonthYear']); ?></td>
                                                    <td><?php if ($row['status'] == 'Completed') {
                                                            echo "<span style='font-size:12px;padding:3px; background-color:green;color:white;font-weight:bold, border-radius:10px;'>Completed</span>";
                                                        } elseif ($row['status'] == 'Incomplete') {
                                                            echo "<span style='font-size:12px;padding:3px; background-color:red;color:white;font-weight:bold, border-radius:10px;'>Incomplete</span>";
                                                        } ?></td>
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
    <script>
        $('#print').click(function() {
            var _h = $('head').clone()
            var _p = $('#printable').clone()
            var _d = "<p class='text-center'><b>Sanction's Report as of (<?php echo date("F d, Y") ?>)</b></p>"
            _p.prepend(_d)
            _p.prepend(_h)

            // Hide DataTables elements
            $('.dataTables_length, .dataTables_filter, .dataTables_info, .dataTables_paginate').hide();

            var nw = window.open("", "", "width=900,height=600")
            nw.document.write(_p.html())
            nw.document.close()
            nw.print()

            // Show DataTables elements again after printing
            setTimeout(function() {
                nw.close()
                $('.dataTables_length, .dataTables_filter, .dataTables_info, .dataTables_paginate').show();
            }, 750)
        })

        $(document).ready(function() {
            // Function to toggle DataTables elements
            function toggleDataTablesElements(show) {
                if (show) {
                    $('.dataTables_length, .dataTables_filter, .dataTables_info, .dataTables_paginate').show();
                } else {
                    $('.dataTables_length, .dataTables_filter, .dataTables_info, .dataTables_paginate').hide();
                }
            }

            // Initial hide on document ready
            toggleDataTablesElements(false);

            // Example event handler (e.g., button click)
            $('#toggleElementsButton').click(function() {
                // Toggle visibility based on current state
                var isVisible = $('.dataTables_length').is(':visible');
                toggleDataTablesElements(!isVisible);
            });
        });
    </script>

</body>

</html>