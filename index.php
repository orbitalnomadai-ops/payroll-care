<?php
        require_once __DIR__ . '/includes/security.php';
payrollcare_require_login();
        
        // Check if the user is logged in
        if (!isset($_SESSION['email'])) {
            header('Location: http://localhost/PayrollCare/login.php');
            exit();
            }
