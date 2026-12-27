<?php
require_once __DIR__ . '/../includes/security.php';
payrollcare_require_hr();
payrollcare_require_post();

    require_once __DIR__ . '/../db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $bonusType = $_POST['bonusType'];
        $Amount = $_POST['amount'];

        // Check if email already exists
    $checkQuery = "SELECT * FROM `bonusinfo` WHERE bonusType = ?";
    $stmt = mysqli_prepare($conn, $checkQuery);
    mysqli_stmt_bind_param($stmt, "s", $bonusType);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    $rowCount = mysqli_stmt_num_rows($stmt);
    mysqli_stmt_close($stmt);

    if ($rowCount > 0) {
        $_SESSION['message'] = 'Bonus type already exists.';
        header('Location: http://localhost/PayrollCare/employeeBonusTable.php');
        exit();
    }
    else
    {
        $insertQuery = "INSERT INTO `bonusinfo`(`bonID`, `bonusType`, `amount`) 
                        VALUES (NULL,?,?)";
        $stmt = mysqli_prepare($conn, $insertQuery);
        mysqli_stmt_bind_param($stmt, "ss", $bonusType, $Amount);
        $runQuery = mysqli_stmt_execute($stmt);

        if ($runQuery) {
            $_SESSION['message'] = 'Data successfully saved.';
            header('Location: http://localhost/PayrollCare/employeeBonusTable.php');
            exit();
        } else {
            $error = mysqli_error($conn);
            $_SESSION['message'] = 'Failed to save data. Error: ' . $error;
            header('Location: http://localhost/PayrollCare/employeeBonusTable.php');
            exit();
        }
    }
}