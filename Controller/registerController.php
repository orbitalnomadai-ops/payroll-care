<?php
require_once __DIR__ . '/../includes/security.php';
payrollcare_require_hr();
payrollcare_require_post();

    require_once __DIR__ . '/../db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // Validate and sanitize user inputs
        $code = $_POST['empCode'];
        $name = $_POST['empName'];
        $email = $_POST['empEmail'];
        $dob = $_POST['empDob'];
        $exp = $_POST['empExp'];
        $grade = $_POST['empGrade'];
        $type = $_POST['empType'];
        $pass = $_POST['empPass'];
    
    // Validate email
    $name = trim((string)$name);
    $code = trim((string)$code);
    $pass = (string)$pass;
    if ($name === '' || $code === '' || strlen($pass) < 10) {
        $_SESSION['message'] = 'Enter the employee details and a password with at least 10 characters.';
        header('Location: ../employeeTable.php');
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['message'] = 'Invalid email address.';
        header('Location: ../employeeTable.php');
        exit();
    }

    // Password Hashing using bcrypt
    $hashedPass = password_hash($pass, PASSWORD_DEFAULT);

    // Check if email already exists
    $checkQuery = "SELECT * FROM `employeesinfo` WHERE email = ?";
    $stmt = mysqli_prepare($conn, $checkQuery);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    $rowCount = mysqli_stmt_num_rows($stmt);
    mysqli_stmt_close($stmt);

    if ($rowCount > 0) {
        $_SESSION['message'] = 'User already exists.';
        header('Location: ../employeeTable.php');
        exit();
    } else {
        // Insert new user using prepared statement
        $insertQuery = "INSERT INTO `employeesinfo`(`empID`, `emp_code`, `full_name`, `email`, `dob`, `emp_type`, `grade`, `experience`, `password`) 
                       VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $insertQuery);
        mysqli_stmt_bind_param($stmt, "ssssssss", $code, $name, $email, $dob, $type, $grade, $exp, $hashedPass);
        $runQuery = mysqli_stmt_execute($stmt);

        if ($runQuery) {
            $_SESSION['message'] = 'Data successfully saved.';
            header('Location: ../employeeTable.php');
            exit();
        } else {
            $error = mysqli_error($conn);
            $_SESSION['message'] = 'Failed to save data. Check the server log for details.';
            header('Location: ../employeeTable.php');
            exit();
        }
    }
}
?>