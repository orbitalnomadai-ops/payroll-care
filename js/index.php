<?php
        session_start();
        
        // Check if the user is logged in
        if (!isset($_SESSION['email'])) {
            header('Location: http://localhost/PayrollCare/login.php');
            exit();
            }
