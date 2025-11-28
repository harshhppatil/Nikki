<?php
require_once '../includes/config.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'Admin') {
    header('Location: ../login.php');
    exit();
}

$user_name = $_SESSION['user_name'];

// Get statistics
$total_patients_query = "SELECT COUNT(*) as count FROM users WHERE role = 'Patient'";
$total_patients = mysqli_fetch_assoc(mysqli_query($conn, $total_patients_query))['count'];

$total_doctors_query = "SELECT COUNT(*) as count FROM doctors";
$total_doctors = mysqli_fetch_assoc(mysqli_query($conn, $total_doctors_query))['count'];

$total_appointments_query = "SELECT COUNT(*) as count FROM appointments";
$total_appointments = mysqli_fetch_assoc(mysqli_query($conn, $total_appointments_query))['count'];

$pending_appointments_query = "SELECT COUNT(*) as count FROM appointments WHERE status = 'pending'";
$pending_appointments = mysqli_fetch_assoc(mysqli_query($conn, $pending_appointments_query))['count'];

// Get recent appointments
$appointments_query = "SELECT a.*, u.full_name as patient_name, d.name as doctor_name 
                       FROM appointments a 
                       JOIN users u ON a.patient_id = u.id 
                       JOIN doctors d ON a.doctor_id = d.id 
                       ORDER BY a.created_at DESC 
                       LIMIT 10";
$appointments = mysqli_query($conn, $appointments_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MediCare</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <a href="../index.php" class="logo">
            <i class="fas fa-hospital"></i>
            MediCare
        </a>
        <div class="nav-links">
            <a href="dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a>
            <a href="manage_appointments.php"><i class="fas fa-calendar-alt"></i> Appointments</a>
            <a href="manage_doctors.php"><i class="fas fa-user-md"></i> Doctors</a>
            <a href="manage_patients.php"><i class="fas fa-users"></i> Patients</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>

    <!-- Dashboard Content -->
    <div class="dashboard">
        <h1>Admin Dashboard</h1>
        <p>Welcome, <?php echo htmlspecialchars($user_name); ?>!</p>

        <!-- Statistics Cards -->
        <div class="stats-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin: 2rem 0;">
            <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <i class="fas fa-users" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3 style="font-size: 2rem; margin-bottom: 0.5rem;"><?php echo $total_patients; ?></h3>
                <p>Total Patients</p>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <i class="fas fa-user-md" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3 style="font-size: 2rem; margin-bottom: 0.5rem;"><?php echo $total_doctors; ?></h3>
                <p>Total Doctors</p>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <i class="fas fa-calendar-check" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3 style="font-size: 2rem; margin-bottom: 0.5rem;"><?php echo $total_appointments; ?></h3>
                <p>Total Appointments</p>
            </div>
            <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <i class="fas fa-clock" style="font-size: 2.5rem; margin-bottom: 1rem;"></i>
                <h3 style="font-size: 2rem; margin-bottom: 0.5rem;"><?php echo $pending_appointments; ?></h3>
                <p>Pending Appointments</p>
            </div>
        </div>

        <!-- Recent Appointments -->
        <div class="appointments-section">
            <h2>Recent Appointments</h2>
            
            <?php if (mysqli_num_rows($appointments) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($appointment = mysqli_fetch_assoc($appointments)): ?>
                            <tr>
                                <td>#<?php echo $appointment['id']; ?></td>
                                <td><?php echo htmlspecialchars($appointment['patient_name']); ?></td>
                                <td><?php echo htmlspecialchars($appointment['doctor_name']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($appointment['appointment_date'])); ?></td>
                                <td><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $appointment['status']; ?>">
                                        <?php echo ucfirst($appointment['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="manage_appointments.php?id=<?php echo $appointment['id']; ?>" 
                                       style="color: #667eea; text-decoration: none;">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No appointments found.</p>
            <?php endif; ?>

            <br>
            <a href="manage_appointments.php" class="btn-book">View All Appointments</a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3><i class="fas fa-hospital"></i> MediCare</h3>
                <p>Hope Hospital - Admin Panel</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <p><a href="dashboard.php">Dashboard</a></p>
                <p><a href="manage_appointments.php">Appointments</a></p>
            </div>
            <div class="footer-section">
                <h3>Contact</h3>
                <p><i class="fas fa-envelope"></i> info@hopehospital.com</p>
            </div>
        </div>
    </footer>

    <script src="../assets/js/script.js"></script>
</body>
</html>
