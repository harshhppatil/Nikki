<?php
require_once '../includes/config.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'Admin') {
    header('Location: ../login.php');
    exit();
}

$success = '';
$error = '';

// Handle delete patient
if (isset($_GET['delete'])) {
    $patient_id = mysqli_real_escape_string($conn, $_GET['delete']);
    $delete_query = "DELETE FROM users WHERE id = $patient_id AND role = 'Patient'";
    if (mysqli_query($conn, $delete_query)) {
        $success = 'Patient deleted successfully!';
    } else {
        $error = 'Failed to delete patient.';
    }
}

// Get all patients
$patients_query = "SELECT u.*, 
                   (SELECT COUNT(*) FROM appointments WHERE patient_id = u.id) as total_appointments 
                   FROM users u 
                   WHERE u.role = 'Patient' 
                   ORDER BY u.created_at DESC";
$patients = mysqli_query($conn, $patients_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Patients - MediCare</title>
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
        <h1>Manage Patients</h1>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <!-- Patients List -->
        <div class="appointments-section">
            <h2>All Patients</h2>
            <?php if (mysqli_num_rows($patients) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Appointments</th>
                            <th>Registered</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($patient = mysqli_fetch_assoc($patients)): ?>
                            <tr>
                                <td>#<?php echo $patient['id']; ?></td>
                                <td><?php echo htmlspecialchars($patient['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($patient['email']); ?></td>
                                <td><?php echo htmlspecialchars($patient['phone'] ?: 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($patient['address'] ?: 'N/A'); ?></td>
                                <td><?php echo $patient['total_appointments']; ?></td>
                                <td><?php echo date('M d, Y', strtotime($patient['created_at'])); ?></td>
                                <td>
                                    <a href="?delete=<?php echo $patient['id']; ?>" 
                                       onclick="return confirm('Are you sure you want to delete this patient? All their appointments will also be deleted.')"
                                       style="color: #ef4444; text-decoration: none;">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No patients found.</p>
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
