<?php
require_once 'includes/config.php';

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : '';
$user_role = $is_logged_in ? $_SESSION['user_role'] : '';

// Redirect logged-in users to their respective dashboards
if ($is_logged_in) {
    if ($user_role == 'Admin') {
        header('Location: admin/dashboard.php');
        exit();
    } elseif ($user_role == 'Patient') {
        header('Location: patient/dashboard.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare - Hospital Management System</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <a href="index.php" class="logo">
            <i class="fas fa-hospital"></i>
            MediCare
        </a>
        <div class="nav-links">
            <a href="index.php"><i class="fas fa-home"></i> Home</a>
            <a href="login.php" class="btn-login"><i class="fas fa-sign-in-alt"></i> Login</a>
            <a href="register.php" class="btn-register"><i class="fas fa-user-plus"></i> Register</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Welcome to Hospital Management System</h1>
            <p>Your health is our priority. Book appointments, check ward information,<br>and more.</p>
            <a href="login.php" class="btn">login</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="features-grid">
            <div class="feature-card">
                <i class="fas fa-calendar-check"></i>
                <h3>Appointment Booking</h3>
                <p>Book appointments with our specialists at your convenience.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-user-md"></i>
                <h3>Expert Doctors</h3>
                <p>Our hospital has the best specialists in various fields.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-bell"></i>
                <h3>Appointment Reminders</h3>
                <p>Get notified about your upcoming appointments.</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-procedures"></i>
                <h3>Ward Management</h3>
                <p>Efficient ward allocation and management for patients.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3><i class="fas fa-hospital"></i> MediCare</h3>
                <p>Hope Hospital<br>Providing quality healthcare since 1990</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <p><a href="index.php">Home</a></p>
                <p><a href="login.php">Login</a></p>
                <p><a href="register.php">Register</a></p>
            </div>
            <div class="footer-section">
                <h3>Contact</h3>
                <p><i class="fas fa-phone"></i> +1 234 567 890</p>
                <p><i class="fas fa-envelope"></i> info@hopehospital.com</p>
                <p><i class="fas fa-map-marker-alt"></i> 123 Medical Street</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>
