<?php
require_once __DIR__ . '/../includes/security.php';
payrollcare_require_hr();
payrollcare_require_post();

    require_once __DIR__ . '/../db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $grade = $_POST['empGrade'];
        $workingDays = $_POST['empWorkdays'];
        $workingRate = $_POST['empWorkrate'];
        $hourlyPayment = $_POST['empHourlypay'];
        $totalWH = $_POST['emptotalWH'];
        $basicSalary = $_POST['empBasicsalary'];

        // Check if email already exists
        $checkQuery = "SELECT * FROM `basicsalaryinfo` WHERE grade = ?";
        $stmt = mysqli_prepare($conn, $checkQuery);
        mysqli_stmt_bind_param($stmt, "s", $grade);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $rowCount = mysqli_stmt_num_rows($stmt);
        mysqli_stmt_close($stmt);

        if ($rowCount > 0) {
            $_SESSION['message'] = 'Basic salary for this grade already exists.';
            header('Location: http://localhost/PayrollCare/employeeBasicsalary.php');
            exit();
        } else {
            $sql = "INSERT INTO `basicsalaryinfo`(`salID`, `grade`, `workingDays`, `workingRate`, `hourlyPayment`, `totalWH`, `basicSalary`) 
                    VALUES (NULL,?,?,?,?,?,?)";
             $stmt = mysqli_prepare($conn, $sql);
             mysqli_stmt_bind_param($stmt, "ssssss", $grade, $workingDays, $workingRate, $hourlyPayment, $totalWH, $basicSalary);
             $runQuery = mysqli_stmt_execute($stmt);

             if ($runQuery) {
                $_SESSION['message'] = 'Data successfully saved.';
                header('Location: http://localhost/PayrollCare/employeeBasicsalary.php');
                exit();
            } else {
                $error = mysqli_error($conn);
                $_SESSION['message'] = 'Failed to save data. Error: ' . $error;
                header('Location: http://localhost/PayrollCare/employeeBasicsalary.php');
                exit();
            }
        }
    }
