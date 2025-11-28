<?php
require_once '../includes/config.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'Admin') {
    header('Location: ../login.php');
    exit();
}

$success = '';
$error = '';

// Handle add doctor
if (isset($_POST['add_doctor'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    
    $insert_query = "INSERT INTO doctors (name, specialization, email, phone) 
                     VALUES ('$name', '$specialization', '$email', '$phone')";
    if (mysqli_query($conn, $insert_query)) {
        $success = 'Doctor added successfully!';
    } else {
        $error = 'Failed to add doctor.';
    }
}

// Handle delete doctor
if (isset($_GET['delete'])) {
    $doctor_id = mysqli_real_escape_string($conn, $_GET['delete']);
    $delete_query = "DELETE FROM doctors WHERE id = $doctor_id";
    if (mysqli_query($conn, $delete_query)) {
        $success = 'Doctor deleted successfully!';
    } else {
        $error = 'Failed to delete doctor.';
    }
}

// Handle toggle availability
if (isset($_POST['toggle_availability'])) {
    $doctor_id = mysqli_real_escape_string($conn, $_POST['doctor_id']);
    $available = mysqli_real_escape_string($conn, $_POST['available']);
    
    $update_query = "UPDATE doctors SET available = $available WHERE id = $doctor_id";
    if (mysqli_query($conn, $update_query)) {
        $success = 'Doctor availability updated!';
    } else {
        $error = 'Failed to update availability.';
    }
}

// Get all doctors
$doctors_query = "SELECT * FROM doctors ORDER BY name";
$doctors = mysqli_query($conn, $doctors_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Doctors - MediCare</title>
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
        <h1>Manage Doctors</h1>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <!-- Add Doctor Form -->
        <div class="form-container" style="max-width: 800px;">
            <h2>Add New Doctor</h2>
            <form method="POST">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="name">Doctor Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="specialization">Specialization</label>
                        <input type="text" id="specialization" name="specialization" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>
                </div>
                <button type="submit" name="add_doctor" class="btn-submit">Add Doctor</button>
            </form>
        </div>

        <!-- Doctors List -->
        <div class="appointments-section">
            <h2>All Doctors</h2>
            <?php if (mysqli_num_rows($doctors) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Specialization</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($doctor = mysqli_fetch_assoc($doctors)): ?>
                            <tr>
                                <td>#<?php echo $doctor['id']; ?></td>
                                <td><?php echo htmlspecialchars($doctor['name']); ?></td>
                                <td><?php echo htmlspecialchars($doctor['specialization']); ?></td>
                                <td><?php echo htmlspecialchars($doctor['email']); ?></td>
                                <td><?php echo htmlspecialchars($doctor['phone']); ?></td>
                                <td>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="doctor_id" value="<?php echo $doctor['id']; ?>">
                                        <input type="hidden" name="available" value="<?php echo $doctor['available'] ? '0' : '1'; ?>">
                                        <button type="submit" name="toggle_availability" 
                                                style="padding: 0.5rem 1rem; border: none; border-radius: 5px; cursor: pointer; background-color: <?php echo $doctor['available'] ? '#10b981' : '#ef4444'; ?>; color: white;">
                                            <?php echo $doctor['available'] ? 'Available' : 'Unavailable'; ?>
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <a href="?delete=<?php echo $doctor['id']; ?>" 
                                       onclick="return confirm('Are you sure you want to delete this doctor?')"
                                       style="color: #ef4444; text-decoration: none;">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No doctors found.</p>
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
