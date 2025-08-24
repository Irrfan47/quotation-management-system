<?php
// Debug login process
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Login Debug Script</h2>";

// Test 1: Check if database connection works
echo "<h3>1. Database Connection Test</h3>";
include 'database.php';

if ($con) {
    echo "✓ Database connected successfully<br>";
} else {
    echo "✗ Database connection failed: " . mysqli_connect_error() . "<br>";
    exit();
}

// Test 2: Check if staff table exists
echo "<h3>2. Staff Table Test</h3>";
$table_check = mysqli_query($con, "SHOW TABLES LIKE 'staff'");
if (mysqli_num_rows($table_check) > 0) {
    echo "✓ Staff table exists<br>";
} else {
    echo "✗ Staff table does not exist<br>";
    exit();
}

// Test 3: Check if admin user exists
echo "<h3>3. Admin User Test</h3>";
$admin_check = mysqli_query($con, "SELECT * FROM staff WHERE username = 'admin'");
if (mysqli_num_rows($admin_check) > 0) {
    $admin = mysqli_fetch_assoc($admin_check);
    echo "✓ Admin user found<br>";
    echo "Username: " . $admin['username'] . "<br>";
    echo "Access: " . $admin['access'] . "<br>";
    echo "Password hash: " . substr($admin['password'], 0, 30) . "...<br>";
} else {
    echo "✗ Admin user not found<br>";
    exit();
}

// Test 4: Test password verification
echo "<h3>4. Password Verification Test</h3>";
$test_password = 'admin123';
$password_valid = password_verify($test_password, $admin['password']);

if ($password_valid) {
    echo "✓ Password verification successful for 'admin123'<br>";
} else {
    echo "✗ Password verification failed for 'admin123'<br>";
    
    // Try to see what's in the password field
    echo "Stored password length: " . strlen($admin['password']) . "<br>";
    echo "Stored password: " . $admin['password'] . "<br>";
    
    // Check if it's already hashed
    if (strlen($admin['password']) < 60) {
        echo "⚠ Password appears to be plain text, not hashed<br>";
        echo "You need to run the password migration script<br>";
    }
}

// Test 5: Test session functionality
echo "<h3>5. Session Test</h3>";
session_start();
$_SESSION['test'] = 'test_value';
if (isset($_SESSION['test']) && $_SESSION['test'] === 'test_value') {
    echo "✓ Session functionality works<br>";
} else {
    echo "✗ Session functionality failed<br>";
}

// Test 6: Simulate login process
echo "<h3>6. Login Process Simulation</h3>";
if ($password_valid) {
    // Simulate setting session variables
    $_SESSION['username'] = $admin['username'];
    $_SESSION['password'] = $admin['password'];
    $_SESSION['access'] = $admin['access'];
    $_SESSION['id_staff'] = $admin['id_staff'];
    $_SESSION['name'] = $admin['name'];
    
    echo "✓ Session variables set:<br>";
    echo "- Username: " . $_SESSION['username'] . "<br>";
    echo "- Access: " . $_SESSION['access'] . "<br>";
    echo "- Name: " . $_SESSION['name'] . "<br>";
    
    // Test verifyStaff function
    include 'database.php';
    if (verifyStaff($con)) {
        echo "✓ verifyStaff function works<br>";
    } else {
        echo "✗ verifyStaff function failed<br>";
    }
} else {
    echo "⚠ Cannot simulate login - password verification failed<br>";
}

echo "<hr>";
echo "<h3>Summary</h3>";
if ($password_valid && isset($_SESSION['username'])) {
    echo "✅ All tests passed! Login should work.<br>";
    echo "<a href='page.php?p=dashboard'>Try Dashboard</a><br>";
} else {
    echo "❌ Some tests failed. Check the issues above.<br>";
}

echo "<hr>";
echo "<a href='index.php'>Back to Login</a> | ";
echo "<a href='setup.php'>Run Setup</a> | ";
echo "<a href='update_passwords.php'>Update Passwords</a>";
?>
