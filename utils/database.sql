-- Create database
CREATE DATABASE IF NOT EXISTS medicare_db;
USE medicare_db;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role ENUM('Admin', 'Patient', 'Doctor') DEFAULT 'Patient',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Doctors table
CREATE TABLE IF NOT EXISTS doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    name VARCHAR(100) NOT NULL,
    specialization VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    available BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Appointments table
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    reason TEXT,
    status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
);

-- Insert default admin user (password: admin123)
-- Note: Run fix_admin.php after importing to set the correct password hash
INSERT INTO users (full_name, email, password, role) VALUES 
('Admin User', 'admin@hospital.com', 'admin123_needs_hash', 'Admin');

-- Insert sample doctors
INSERT INTO doctors (name, specialization, email, phone) VALUES 
('Dr. Robert Wilson', 'General Surgery', 'robert.wilson@hospital.com', '1234567890'),
('Dr. Sarah Johnson', 'Cardiology', 'sarah.johnson@hospital.com', '1234567891'),
('Dr. Michael Brown', 'Pediatrics', 'michael.brown@hospital.com', '1234567892'),
('Dr. Emily Davis', 'Orthopedics', 'emily.davis@hospital.com', '1234567893'),
('Dr. James Miller', 'Neurology', 'james.miller@hospital.com', '1234567894');
