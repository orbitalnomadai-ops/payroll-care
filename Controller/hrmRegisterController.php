<?php
require_once __DIR__ . '/../includes/security.php';
payrollcare_require_hr();
payrollcare_require_post();

    require_once __DIR__ . '/../db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // Validate and sanitize user inputs
        $user = $_POST['hrmUsername'];
        $email = $_POST['hrmEmail'];
        $pass = $_POST['hrmPass'];
    
    // Validate email
    $user = trim((string)$user);
    $pass = (string)$pass;
    if ($user === '' || strlen($pass) < 10) {
        $_SESSION['message'] = 'Enter a username and a password with at least 10 characters.';
        header('Location: ../hrmTable.php');
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['message'] = 'Invalid email address.';
        header('Location: ../hrmTable.php');
        exit();
    }

    // Password Hashing using bcrypt
    $hashedPass = password_hash($pass, PASSWORD_DEFAULT);

    // Check if email already exists
    $checkQuery = "SELECT * FROM `hrminfo` WHERE email = ?";
    $stmt = mysqli_prepare($conn, $checkQuery);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    $rowCount = mysqli_stmt_num_rows($stmt);
    mysqli_stmt_close($stmt);

    if ($rowCount > 0) {
        $_SESSION['message'] = 'User already exists.';
        header('Location: ../hrmTable.php');
        exit();
    } else {
        // Insert new user using prepared statement
        $insertQuery = "INSERT INTO `hrminfo`(`hrmId`, `username`, `email`, `password`)  
                       VALUES (NULL, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $insertQuery);
        mysqli_stmt_bind_param($stmt, "sss", $user, $email, $hashedPass);
        $runQuery = mysqli_stmt_execute($stmt);

        if ($runQuery) {
            $_SESSION['message'] = 'Data successfully saved.';
            header('Location: ../hrmTable.php');
            exit();
        } else {
            $error = mysqli_error($conn);
            $_SESSION['message'] = 'Failed to save data. Check the server log for details.';
            header('Location: ../hrmTable.php');
            exit();
        }
    }
}
?>