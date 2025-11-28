<?php
require_once '../includes/config.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'Admin') {
    header('Location: ../login.php');
    exit();
}

$success = '';
$error = '';

// Handle appointment status update
if (isset($_POST['update_status'])) {
    $appointment_id = mysqli_real_escape_string($conn, $_POST['appointment_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $update_query = "UPDATE appointments SET status = '$new_status' WHERE id = $appointment_id";
    if (mysqli_query($conn, $update_query)) {
        $success = 'Appointment status updated successfully!';
    } else {
        $error = 'Failed to update appointment status.';
    }
}

// Handle appointment deletion
if (isset($_GET['delete'])) {
    $appointment_id = mysqli_real_escape_string($conn, $_GET['delete']);
    $delete_query = "DELETE FROM appointments WHERE id = $appointment_id";
    if (mysqli_query($conn, $delete_query)) {
        $success = 'Appointment deleted successfully!';
    } else {
        $error = 'Failed to delete appointment.';
    }
}

// Get all appointments
$appointments_query = "SELECT a.*, u.full_name as patient_name, u.email as patient_email, 
                       d.name as doctor_name, d.specialization 
                       FROM appointments a 
                       JOIN users u ON a.patient_id = u.id 
                       JOIN doctors d ON a.doctor_id = d.id 
                       ORDER BY a.appointment_date DESC, a.appointment_time DESC";
$appointments = mysqli_query($conn, $appointments_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments - MediCare</title>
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

    <!-- Content -->
    <div class="dashboard">
        <h1>Manage Appointments</h1>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="appointments-section">
            <?php if (mysqli_num_rows($appointments) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Date & Time</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($appointment = mysqli_fetch_assoc($appointments)): ?>
                            <tr>
                                <td>#<?php echo $appointment['id']; ?></td>
                                <td>
                                    <?php echo htmlspecialchars($appointment['patient_name']); ?><br>
                                    <small><?php echo htmlspecialchars($appointment['patient_email']); ?></small>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($appointment['doctor_name']); ?><br>
                                    <small><?php echo htmlspecialchars($appointment['specialization']); ?></small>
                                </td>
                                <td>
                                    <?php echo date('M d, Y', strtotime($appointment['appointment_date'])); ?><br>
                                    <small><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></small>
                                </td>
                                <td><?php echo htmlspecialchars($appointment['reason'] ?: 'N/A'); ?></td>
                                <td>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                        <select name="status" onchange="this.form.submit()" 
                                                style="padding: 0.5rem; border-radius: 5px; border: 1px solid #ddd;">
                                            <option value="pending" <?php echo $appointment['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="confirmed" <?php echo $appointment['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                            <option value="cancelled" <?php echo $appointment['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                            <option value="completed" <?php echo $appointment['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                                <td>
                                    <a href="?delete=<?php echo $appointment['id']; ?>" 
                                       onclick="return confirm('Are you sure you want to delete this appointment?')"
                                       style="color: #ef4444; text-decoration: none;">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No appointments found.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3><i class="fas fa-hospital"></i> MediCare</h3>
                <p>Hope Hospital - Admin Panel</p>
            </div>
        </div>
    </footer>

    <script src="../assets/js/script.js"></script>
</body>
</html>
