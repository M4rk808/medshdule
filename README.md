# Medical Appointment Scheduler

A comprehensive web-based system for managing medical appointments between patients and doctors.

## Features

- **Patient Registration & Login**: Secure user authentication with password hashing
- **Doctor Management**: Admin can add and manage doctors
- **Appointment Booking**: Patients can book appointments with available doctors
- **Appointment Management**: Admin can approve/cancel appointments
- **Dashboard**: Separate dashboards for patients and admins with statistics
- **Security**: SQL injection prevention, input validation, and session management

## Installation

1. **Prerequisites**:
   - XAMPP (Apache, MySQL, PHP)
   - Web browser

2. **Setup**:
   - Clone or download the project to `C:\xampp\htdocs\medical_scheduler`
   - Start XAMPP and ensure Apache and MySQL are running
   - Open `http://localhost/medical_scheduler/setup_database.php` in your browser to initialize the database

3. **Default Admin Account**:
   - Email: `admin@admin.com`
   - Password: `admin123`

## Usage

### For Patients:
1. Register a new account or login
2. View dashboard with appointment statistics
3. Book new appointments with available doctors
4. View and manage existing appointments

### For Admins:
1. Login with admin credentials
2. View dashboard with system statistics
3. Add new doctors to the system
4. Manage appointment requests (approve/cancel)

## Security Features

- Prepared statements to prevent SQL injection
- Password hashing with bcrypt
- Input validation and sanitization
- Session-based authentication
- Role-based access control

## Database Schema

### Users Table
- id (Primary Key)
- name
- email (Unique)
- password (Hashed)
- role (admin/patient)
- created_at

### Doctors Table
- id (Primary Key)
- name
- specialization
- created_at

### Appointments Table
- id (Primary Key)
- user_id (Foreign Key)
- doctor_id (Foreign Key)
- date
- time
- status (Pending/Approved/Cancelled)
- created_at

## File Structure

```
medical_scheduler/
├── index.php                 # Home page
├── setup_database.php        # Database initialization
├── includes/
│   ├── config.php           # Database connection
│   ├── header.php           # HTML header
│   └── footer.php           # HTML footer
├── assets/
│   └── style.css            # CSS styles
├── auth/
│   ├── login.php            # User login
│   ├── register.php         # User registration
│   └── logout.php           # User logout
├── admin/
│   ├── dashboard.php        # Admin dashboard
│   ├── doctors.php          # Doctor management
│   ├── appointments.php     # Appointment management
│   └── style.css            # Admin styles
└── patient/
    ├── dashboard.php        # Patient dashboard
    ├── book.php             # Book appointments
    └── appointments.php     # View appointments
```

## Technologies Used

- **Backend**: PHP 7+
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, Bootstrap 5
- **Security**: Prepared statements, password hashing

## Contributing   

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is open source and available under the MIT License.