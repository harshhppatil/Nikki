<?php
// Fix admin password
$conn = mysqli_connect('localhost', 'root', '', 'medicare_db');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "<h2>Fixing Admin Password...</h2>";

// Check if admin exists
$check = "SELECT * FROM users WHERE email = 'admin@hospital.com'";
$result = mysqli_query($conn, $check);

if (mysqli_num_rows($result) > 0) {
    // Admin exists, update password
    $new_password = password_hash('admin123', PASSWORD_DEFAULT);
    $update = "UPDATE users SET password = '$new_password', role = 'Admin' WHERE email = 'admin@hospital.com'";
    
    if (mysqli_query($conn, $update)) {
        echo "<p style='color: green; font-size: 20px;'>✓ Admin password has been reset successfully!</p>";
        echo "<p><strong>Login credentials:</strong></p>";
        echo "<ul>";
        echo "<li>Email: <strong>admin@hospital.com</strong></li>";
        echo "<li>Password: <strong>admin123</strong></li>";
        echo "<li>Role: <strong>Admin</strong></li>";
        echo "</ul>";
        
        // Verify the password
        $verify = mysqli_query($conn, "SELECT password FROM users WHERE email = 'admin@hospital.com'");
        $admin = mysqli_fetch_assoc($verify);
        
        if (password_verify('admin123', $admin['password'])) {
            echo "<p style='color: green;'>✓ Password verified - it's working correctly now!</p>";
        }
    } else {
        echo "<p style='color: red;'>Error updating password: " . mysqli_error($conn) . "</p>";
    }
} else {
    // Admin doesn't exist, create it
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $insert = "INSERT INTO users (full_name, email, password, role) VALUES ('Admin User', 'admin@hospital.com', '$password', 'Admin')";
    
    if (mysqli_query($conn, $insert)) {
        echo "<p style='color: green; font-size: 20px;'>✓ Admin user created successfully!</p>";
        echo "<p><strong>Login credentials:</strong></p>";
        echo "<ul>";
        echo "<li>Email: <strong>admin@hospital.com</strong></li>";
        echo "<li>Password: <strong>admin123</strong></li>";
        echo "<li>Role: <strong>Admin</strong></li>";
        echo "</ul>";
    } else {
        echo "<p style='color: red;'>Error creating admin: " . mysqli_error($conn) . "</p>";
    }
}

mysqli_close($conn);

echo "<br><br>";
echo "<a href='login.php' style='background: #667eea; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-size: 18px;'>Go to Login Page</a>";
?>
