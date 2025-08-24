<?php
// Simple status checker
session_start();
include 'database.php';

echo "<h2>System Status Check</h2>";

// Check database connection
if ($con) {
    echo "✅ Database connected<br>";
    
    // Check if staff table exists
    $result = mysqli_query($con, "SHOW TABLES LIKE 'staff'");
    if (mysqli_num_rows($result) > 0) {
        echo "✅ Staff table exists<br>";
        
        // Check admin user
        $admin_result = mysqli_query($con, "SELECT * FROM staff WHERE username = 'admin'");
        if (mysqli_num_rows($admin_result) > 0) {
            $admin = mysqli_fetch_assoc($admin_result);
            echo "✅ Admin user found<br>";
            echo "Username: " . $admin['username'] . "<br>";
            echo "Access: " . $admin['access'] . "<br>";
            
            // Check password type
            $password = $admin['password'];
            if (strlen($password) >= 60) {
                echo "Password: Hashed (" . strlen($password) . " chars)<br>";
            } else {
                echo "Password: Plain text (" . strlen($password) . " chars)<br>";
            }
            
            // Test login
            if (strlen($password) >= 60) {
                // Test hashed password
                if (password_verify('admin123', $password)) {
                    echo "✅ Password verification works<br>";
                } else {
                    echo "❌ Password verification failed<br>";
                }
            } else {
                // Test plain text password
                if ($password === 'admin123') {
                    echo "✅ Plain text password matches<br>";
                } else {
                    echo "❌ Plain text password doesn't match<br>";
                }
            }
        } else {
            echo "❌ Admin user not found<br>";
        }
    } else {
        echo "❌ Staff table not found<br>";
    }
} else {
    echo "❌ Database connection failed<br>";
}

echo "<hr>";
echo "<h3>Quick Actions</h3>";
echo "<a href='index.php'>Try Login</a> | ";
echo "<a href='migrate_passwords.php'>Migrate to Hashed Passwords</a> | ";
echo "<a href='debug_login.php'>Debug Login</a>";
?>
