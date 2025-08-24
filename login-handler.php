<?php
session_start();
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    if (empty($username) || empty($password)) {
        header("Location: index.php?error=1");
        exit();
    }
    
    // Query to check user credentials
    $query = "SELECT * FROM staff WHERE username = ?";
    $stmt = mysqli_prepare($con, $query);
    
    if (!$stmt) {
        die("Prepare failed: " . mysqli_error($con));
    }
    
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        // Check if password is hashed or plain text
        $password_valid = false;
        
        if (strlen($user['password']) >= 60) {
            // Password appears to be hashed, use password_verify
            $password_valid = password_verify($password, $user['password']);
        } else {
            // Password appears to be plain text, do direct comparison
            $password_valid = ($password === $user['password']);
        }
        
        if ($password_valid) {
            // Set session variables
            $_SESSION['username'] = $user['username'];
            $_SESSION['password'] = $user['password'];
            $_SESSION['access'] = $user['access'];
            $_SESSION['id_staff'] = $user['id_staff'];
            $_SESSION['name'] = $user['name'];
            
            // Update last login
            $update_query = "UPDATE staff SET last_login = NOW() WHERE id_staff = ?";
            $update_stmt = mysqli_prepare($con, $update_query);
            mysqli_stmt_bind_param($update_stmt, "i", $user['id_staff']);
            mysqli_stmt_execute($update_stmt);
            
            // Redirect to dashboard
            header("Location: page.php?p=dashboard");
            exit();
        } else {
            // Invalid password
            header("Location: index.php?error=1");
            exit();
        }
    } else {
        // Invalid username
        header("Location: index.php?error=1");
        exit();
    }
} else {
    // Not a POST request
    header("Location: index.php");
    exit();
}
?>
