<?php
require_once __DIR__ . '/../includes/security.php';
payrollcare_require_hr();
payrollcare_require_post();

    require_once __DIR__ . '/../db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $dedType = $_POST['DedType'];
        $rate = $_POST['rate'];

        // Check if email already exists
    $checkQuery = "SELECT * FROM `deductioninfo` WHERE deductionTypes = ?";
    $stmt = mysqli_prepare($conn, $checkQuery);
    mysqli_stmt_bind_param($stmt, "s", $dedType);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    $rowCount = mysqli_stmt_num_rows($stmt);
    mysqli_stmt_close($stmt);

    if ($rowCount > 0) {
        $_SESSION['message'] = 'Bonus type already exists.';
        header('Location: http://localhost/PayrollCare/employeeDedTable.php');
        exit();
    }
    else
    {
        $insertQuery = "INSERT INTO `deductioninfo`(`dedID`, `deductionTypes`, `rate`) 
                        VALUES (NULL,?,?)";
        $stmt = mysqli_prepare($conn, $insertQuery);
        mysqli_stmt_bind_param($stmt, "ss", $dedType, $rate);
        $runQuery = mysqli_stmt_execute($stmt);

        if ($runQuery) {
            $_SESSION['message'] = 'Data successfully saved.';
            header('Location: http://localhost/PayrollCare/employeeDedTable.php');
            exit();
        } else {
            $error = mysqli_error($conn);
            $_SESSION['message'] = 'Failed to save data. Error: ' . $error;
            header('Location: http://localhost/PayrollCare/employeeDedTable.php');
            exit();
        }
    }
}