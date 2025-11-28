<?php
require_once '../includes/config.php';

// Check if user is logged in and is a patient
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'Patient') {
    header('Location: ../login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$error = '';
$success = '';

// Fetch all doctors
$doctors_query = "SELECT * FROM doctors WHERE available = 1 ORDER BY name";
$doctors = mysqli_query($conn, $doctors_query);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $doctor_id = mysqli_real_escape_string($conn, $_POST['doctor_id']);
    $appointment_date = mysqli_real_escape_string($conn, $_POST['appointment_date']);
    $appointment_time = mysqli_real_escape_string($conn, $_POST['appointment_time']);
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);

    if (empty($doctor_id) || empty($appointment_date) || empty($appointment_time)) {
        $error = 'Please fill in all required fields';
    } else {
        // Check if appointment slot is available
        $check_query = "SELECT * FROM appointments 
                       WHERE doctor_id = $doctor_id 
                       AND appointment_date = '$appointment_date' 
                       AND appointment_time = '$appointment_time'
                       AND status != 'cancelled'";
        $check_result = mysqli_query($conn, $check_query);

        if (mysqli_num_rows($check_result) > 0) {
            $error = 'This time slot is already booked. Please choose another time.';
        } else {
            // Insert appointment
            $insert_query = "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, reason, status) 
                            VALUES ($user_id, $doctor_id, '$appointment_date', '$appointment_time', '$reason', 'pending')";

            if (mysqli_query($conn, $insert_query)) {
                $success = 'Appointment booked successfully!';
            } else {
                $error = 'Failed to book appointment. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - MediCare</title>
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
            <a href="../index.php"><i class="fas fa-home"></i> Home</a>
            <a href="dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a>
            <a href="book_appointment.php"><i class="fas fa-calendar-plus"></i> Book Appointment</a>
            <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>

    <!-- Booking Form -->
    <div class="form-container">
        <h2>Book an Appointment</h2>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <?php echo $success; ?>
                <br><a href="dashboard.php">View your appointments</a>
            </div>
        <?php endif; ?>

        <form method="POST" action="book_appointment.php">
            <div class="form-group">
                <label for="doctor_id">Select Doctor</label>
                <select id="doctor_id" name="doctor_id" required>
                    <option value="">Choose a doctor...</option>
                    <?php 
                    mysqli_data_seek($doctors, 0); // Reset pointer
                    while ($doctor = mysqli_fetch_assoc($doctors)): 
                    ?>
                        <option value="<?php echo $doctor['id']; ?>">
                            <?php echo htmlspecialchars($doctor['name']); ?> - <?php echo htmlspecialchars($doctor['specialization']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="appointment_date">Date</label>
                <input type="date" id="appointment_date" name="appointment_date" 
                       min="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="form-group">
                <label for="appointment_time">Time</label>
                <select id="appointment_time" name="appointment_time" required>
                    <option value="">Select time...</option>
                    <option value="09:00:00">9:00 AM</option>
                    <option value="10:00:00">10:00 AM</option>
                    <option value="11:00:00">11:00 AM</option>
                    <option value="12:00:00">12:00 PM</option>
                    <option value="14:00:00">2:00 PM</option>
                    <option value="15:00:00">3:00 PM</option>
                    <option value="16:00:00">4:00 PM</option>
                    <option value="17:00:00">5:00 PM</option>
                </select>
            </div>

            <div class="form-group">
                <label for="reason">Reason for Visit</label>
                <textarea id="reason" name="reason" placeholder="Fracture/Leg" rows="4"></textarea>
            </div>

            <button type="submit" class="btn-submit">Book Appointment</button>
        </form>

        <div class="form-footer">
            <a href="dashboard.php">Back to Dashboard</a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3><i class="fas fa-hospital"></i> MediCare</h3>
                <p>Hope Hospital</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <p><a href="../index.php">Home</a></p>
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
