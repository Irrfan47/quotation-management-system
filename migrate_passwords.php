<?php
/**
 * Password Migration Script
 * This script will convert all plain text passwords to hashed passwords
 * Run this ONCE after the system is working
 * DELETE this file after successful migration
 */

session_start();
include 'database.php';

echo "<h2>Password Migration Script</h2>";
echo "<p>This script will convert plain text passwords to hashed passwords.</p>";

// Check if passwords are already hashed
$check_query = "SELECT password FROM staff LIMIT 1";
$check_result = mysqli_query($con, $check_query);

if ($check_result && mysqli_num_rows($check_result) > 0) {
    $check_data = mysqli_fetch_assoc($check_result);
    
    // Check if passwords are already hashed
    if (strlen($check_data['password']) >= 60) {
        echo "<p>✅ Passwords are already hashed. No migration needed.</p>";
        echo "<p><a href='index.php'>Go to Login</a></p>";
        exit();
    }
}

echo "<p>Starting password migration...</p>";

// Get all staff members
$staff_query = "SELECT id_staff, username, password FROM staff";
$staff_result = mysqli_query($con, $staff_query);

if (!$staff_result) {
    echo "<p>❌ Error querying staff table: " . mysqli_error($con) . "</p>";
    exit();
}

$total_users = mysqli_num_rows($staff_result);
$updated = 0;
$skipped = 0;

echo "<p>Found $total_users users to process...</p>";

while ($staff = mysqli_fetch_assoc($staff_result)) {
    $id_staff = $staff['id_staff'];
    $username = $staff['username'];
    $current_password = $staff['password'];
    
    // Check if password is already hashed
    if (strlen($current_password) >= 60) {
        echo "<p>⏭️ Skipping $username - already hashed</p>";
        $skipped++;
        continue;
    }
    
    // Hash the plain text password
    $hashed_password = password_hash($current_password, PASSWORD_DEFAULT);
    
    // Update the password
    $update_query = "UPDATE staff SET password = ? WHERE id_staff = ?";
    $update_stmt = mysqli_prepare($con, $update_query);
    
    if ($update_stmt) {
        mysqli_stmt_bind_param($update_stmt, "si", $hashed_password, $id_staff);
        
        if (mysqli_stmt_execute($update_stmt)) {
            echo "<p>✅ Updated password for user: $username</p>";
            $updated++;
        } else {
            echo "<p>❌ Failed to update password for user: $username - " . mysqli_stmt_error($update_stmt) . "</p>";
        }
        
        mysqli_stmt_close($update_stmt);
    } else {
        echo "<p>❌ Failed to prepare update for user: $username - " . mysqli_error($con) . "</p>";
    }
}

echo "<hr>";
echo "<h3>Migration Complete!</h3>";
echo "<p>Total users: $total_users</p>";
echo "<p>Updated: $updated</p>";
echo "<p>Skipped: $skipped</p>";

if ($updated > 0) {
    echo "<p>✅ Successfully migrated $updated passwords to hashed format!</p>";
    echo "<p><strong>IMPORTANT: Delete this file now for security!</strong></p>";
    
    // Test the migration
    echo "<h3>Testing Migration</h3>";
    $test_query = "SELECT username, password FROM staff WHERE username = 'admin'";
    $test_result = mysqli_query($con, $test_query);
    
    if ($test_result && mysqli_num_rows($test_result) > 0) {
        $admin = mysqli_fetch_assoc($test_result);
        if (password_verify('admin123', $admin['password'])) {
            echo "<p>✅ Admin password verification successful!</p>";
        } else {
            echo "<p>❌ Admin password verification failed!</p>";
        }
    }
} else {
    echo "<p>ℹ️ No passwords were updated.</p>";
}

echo "<hr>";
echo "<p><a href='index.php'>Go to Login</a> | ";
echo "<a href='debug_login.php'>Debug Login</a></p>";
?>
