<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<html><head><title>Database Connection Test</title><style>
body { font-family: Arial; max-width: 800px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
.container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
h1 { color: #667eea; }
.success { background: #d1fae5; color: #065f46; padding: 15px; border-radius: 5px; margin: 10px 0; border: 1px solid #10b981; }
.error { background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 5px; margin: 10px 0; border: 1px solid #ef4444; }
.info { background: #dbeafe; color: #1e40af; padding: 15px; border-radius: 5px; margin: 10px 0; border: 1px solid #3b82f6; }
table { width: 100%; border-collapse: collapse; margin: 20px 0; }
th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
th { background: #667eea; color: white; }
button { background: #667eea; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin: 10px 5px; }
button:hover { background: #5568d3; }
</style></head><body><div class='container'>";

echo "<h1>🔍 Database Connection Test</h1>";

// Test 1: Check if config file exists
echo "<h2>Test 1: Configuration File</h2>";
if (file_exists('config.php')) {
    echo "<div class='success'>✓ config.php file found</div>";
} else {
    echo "<div class='error'>✗ config.php file not found!</div>";
}

// Test 2: Test database connection
echo "<h2>Test 2: Database Connection</h2>";
$conn = mysqli_connect('localhost', 'root', '', 'medicare_db');

if ($conn) {
    echo "<div class='success'>✓ Successfully connected to MySQL database 'medicare_db'</div>";
    
    // Test 3: Check tables
    echo "<h2>Test 3: Database Tables</h2>";
    $tables_query = "SHOW TABLES";
    $tables_result = mysqli_query($conn, $tables_query);
    
    if ($tables_result) {
        $table_count = mysqli_num_rows($tables_result);
        if ($table_count > 0) {
            echo "<div class='success'>✓ Found $table_count tables in database</div>";
            echo "<table><tr><th>Table Name</th><th>Row Count</th></tr>";
            while ($row = mysqli_fetch_array($tables_result)) {
                $table_name = $row[0];
                $count_query = "SELECT COUNT(*) as count FROM $table_name";
                $count_result = mysqli_query($conn, $count_query);
                $count = mysqli_fetch_assoc($count_result)['count'];
                echo "<tr><td>$table_name</td><td>$count rows</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<div class='error'>✗ No tables found! Please import database.sql file</div>";
            echo "<div class='info'><strong>Steps to import:</strong><br>
            1. Open phpMyAdmin: <a href='http://localhost/phpmyadmin' target='_blank'>http://localhost/phpmyadmin</a><br>
            2. Select 'medicare_db' database<br>
            3. Click 'Import' tab<br>
            4. Choose file: d:\\xampp\\htdocs\\Nikki\\database.sql<br>
            5. Click 'Go'</div>";
        }
    }
    
    // Test 4: Check admin user
    echo "<h2>Test 4: Admin User</h2>";
    $admin_query = "SELECT * FROM users WHERE email = 'admin@hospital.com'";
    $admin_result = mysqli_query($conn, $admin_query);
    
    if ($admin_result && mysqli_num_rows($admin_result) > 0) {
        $admin = mysqli_fetch_assoc($admin_result);
        echo "<div class='success'>✓ Admin user found!</div>";
        echo "<table>
        <tr><th>Field</th><th>Value</th></tr>
        <tr><td>Email</td><td>" . htmlspecialchars($admin['email']) . "</td></tr>
        <tr><td>Name</td><td>" . htmlspecialchars($admin['full_name']) . "</td></tr>
        <tr><td>Role</td><td>" . htmlspecialchars($admin['role']) . "</td></tr>
        <tr><td>Password Hash</td><td>" . substr($admin['password'], 0, 30) . "...</td></tr>
        </table>";
        
        // Test password
        echo "<h2>Test 5: Password Verification</h2>";
        if (password_verify('admin123', $admin['password'])) {
            echo "<div class='success'>✓ Password 'admin123' is correct!</div>";
        } else {
            echo "<div class='error'>✗ Password verification failed!</div>";
            echo "<div class='info'>Re-creating admin user with correct password...</div>";
            
            $new_password = password_hash('admin123', PASSWORD_DEFAULT);
            $update_query = "UPDATE users SET password = '$new_password' WHERE email = 'admin@hospital.com'";
            if (mysqli_query($conn, $update_query)) {
                echo "<div class='success'>✓ Admin password has been reset to: admin123</div>";
            }
        }
        
    } else {
        echo "<div class='error'>✗ Admin user not found!</div>";
        echo "<div class='info'>Creating admin user now...</div>";
        
        $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
        $create_admin = "INSERT INTO users (full_name, email, password, role) 
                        VALUES ('Admin User', 'admin@hospital.com', '$password_hash', 'Admin')";
        
        if (mysqli_query($conn, $create_admin)) {
            echo "<div class='success'>✓ Admin user created successfully!<br>
            Email: admin@hospital.com<br>
            Password: admin123<br>
            Role: Admin</div>";
        } else {
            echo "<div class='error'>✗ Failed to create admin user: " . mysqli_error($conn) . "</div>";
        }
    }
    
    // Test 6: Check doctors
    echo "<h2>Test 6: Doctors Data</h2>";
    $doctors_query = "SELECT COUNT(*) as count FROM doctors";
    $doctors_result = mysqli_query($conn, $doctors_query);
    if ($doctors_result) {
        $doctors_count = mysqli_fetch_assoc($doctors_result)['count'];
        if ($doctors_count > 0) {
            echo "<div class='success'>✓ Found $doctors_count doctors in database</div>";
        } else {
            echo "<div class='error'>✗ No doctors found! Database may not be fully imported.</div>";
        }
    }
    
    mysqli_close($conn);
    
} else {
    echo "<div class='error'>✗ Failed to connect to database: " . mysqli_connect_error() . "</div>";
    echo "<div class='info'><strong>Troubleshooting Steps:</strong><br>
    1. Make sure MySQL is running in XAMPP Control Panel<br>
    2. Open phpMyAdmin: <a href='http://localhost/phpmyadmin' target='_blank'>http://localhost/phpmyadmin</a><br>
    3. Create a new database named: <strong>medicare_db</strong><br>
    4. Import the file: d:\\xampp\\htdocs\\Nikki\\database.sql</div>";
}

echo "<h2>Quick Actions</h2>";
echo "<button onclick=\"window.location.href='setup_guide.html'\">Setup Guide</button>";
echo "<button onclick=\"window.location.href='login.php'\">Go to Login</button>";
echo "<button onclick=\"window.location.href='index.php'\">Go to Homepage</button>";
echo "<button onclick=\"window.open('http://localhost/phpmyadmin', '_blank')\">Open phpMyAdmin</button>";

echo "</div></body></html>";
?>
