# MediCare - Hospital Management System

A comprehensive hospital management system for Hope Hospital built with PHP, MySQL, HTML, CSS, and JavaScript.

## Features

- **User Authentication**: Secure login and registration for Patients, Doctors, and Admins
- **Patient Dashboard**: View and manage appointments
- **Appointment Booking**: Easy-to-use interface for booking appointments with doctors
- **Doctor Management**: List of available doctors with specializations
- **Responsive Design**: Works on desktop and mobile devices

## Installation

1. **Prerequisites**
   - XAMPP (or any other Apache/MySQL server)
   - PHP 7.4 or higher
   - MySQL 5.7 or higher

2. **Setup Steps**

   a. Clone or download this repository to your XAMPP `htdocs` directory:
   ```
   d:\xampp\htdocs\Nikki\
   ```

   b. Import the database:
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `medicare_db`
   - Import the `utils/database.sql` file

   c. Configure database connection:
   - The default settings in `includes/config.php` are:
     - Host: localhost
     - Username: root
     - Password: (empty)
     - Database: medicare_db
   - Modify these settings if your setup is different

3. **Access the Application**
   - Open your browser and navigate to: `http://localhost:5000` or `http://127.0.0.1:5000`

## Default Login Credentials

**Admin Account:**
- Email: admin@hospital.com
- Password: admin123
- Role: Admin

## Project Structure

```
Nikki/
├── assets/                 # Static assets
│   ├── css/
│   │   └── styles.css     # Main stylesheet
│   └── js/
│       └── script.js      # JavaScript functions
├── includes/              # PHP includes
│   └── config.php         # Database configuration
├── admin/                 # Admin panel
│   ├── dashboard.php      # Admin dashboard
│   ├── manage_appointments.php
│   ├── manage_doctors.php
│   └── manage_patients.php
├── patient/              # Patient portal
│   ├── dashboard.php     # Patient dashboard
│   └── book_appointment.php
├── utils/                # Utility files
│   ├── database.sql      # Database schema
│   ├── fix_admin.php     # Admin password reset
│   ├── setup_guide.html  # Setup instructions
│   └── test_connection.php # DB test
├── index.php            # Homepage
├── login.php            # Login page
├── register.php         # Registration page
├── logout.php           # Logout handler
└── README.md            # This file
```

## Database Schema

### Users Table
- id (Primary Key)
- full_name
- email (Unique)
- password (Hashed)
- phone
- address
- role (Admin/Patient/Doctor)
- created_at

### Doctors Table
- id (Primary Key)
- user_id (Foreign Key)
- name
- specialization
- email
- phone
- available
- created_at

### Appointments Table
- id (Primary Key)
- patient_id (Foreign Key)
- doctor_id (Foreign Key)
- appointment_date
- appointment_time
- reason
- status (pending/confirmed/cancelled/completed)
- created_at

## Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Icons**: Font Awesome 6.0
- **Server**: Apache (XAMPP)

## Features in Detail

### For Patients
- Register and create an account
- Login to access dashboard
- View all appointments
- Book new appointments with available doctors
- See appointment status (pending/confirmed/cancelled)

### Security Features
- Password hashing using PHP's `password_hash()`
- SQL injection prevention using `mysqli_real_escape_string()`
- Session management for authentication
- Role-based access control

## Sample Doctors

The system comes pre-loaded with 5 sample doctors:
1. Dr. Robert Wilson - General Surgery
2. Dr. Sarah Johnson - Cardiology
3. Dr. Michael Brown - Pediatrics
4. Dr. Emily Davis - Orthopedics
5. Dr. James Miller - Neurology

## Troubleshooting

**Issue: Cannot connect to database**
- Make sure XAMPP is running
- Verify MySQL service is active
- Check database credentials in `config.php`

**Issue: Session errors**
- Clear browser cache and cookies
- Check PHP session configuration

**Issue: Page not found**
- Ensure all files are in the correct directory
- Check Apache configuration in XAMPP

## Future Enhancements

- Admin panel for managing doctors and appointments
- Email notifications for appointments
- Doctor dashboard to view patient appointments
- Ward management system
- Prescription management
- Medical records storage

## Support

For issues or questions, please contact: info@hopehospital.com

## License

This project is created for educational purposes.

---

**Hope Hospital - Your health is our priority**
