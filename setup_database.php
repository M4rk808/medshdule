<?php
mysqli_report(MYSQLI_REPORT_OFF);

// Database connection
$conn = new mysqli("localhost","root","");
if($conn->connect_error){
    die("Database connection failed: " . $conn->connect_error);
}

$database = 'medical_scheduler';
$conn->query("CREATE DATABASE IF NOT EXISTS `$database`");
$conn->select_db($database);

$tablesToCheck = ['appointments', 'users', 'doctors'];
$hasInvalidTable = false;
foreach($tablesToCheck as $tableName) {
    if(@$conn->query("SHOW CREATE TABLE `$tableName`") === false) {
        $hasInvalidTable = true;
        break;
    }
}

if($hasInvalidTable) {
    runQuery($conn, "DROP DATABASE IF EXISTS `$database`");
    runQuery($conn, "CREATE DATABASE `$database`");
    $conn->select_db($database);
}

function runQuery($conn, $sql) {
    if($conn->query($sql) === false) {
        echo "SQL error: " . $conn->error . "\n";
        return false;
    }
    return true;
}

runQuery($conn, "CREATE TABLE IF NOT EXISTS doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    specialization VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

runQuery($conn, "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'patient', 'doctor') DEFAULT 'patient',
    doctor_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id)
)");

runQuery($conn, "CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    doctor_id INT NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL,
    status ENUM('Pending', 'Approved', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (doctor_id) REFERENCES doctors(id)
)");

runQuery($conn, "ALTER TABLE appointments DROP COLUMN IF EXISTS archived");

runQuery($conn, "CREATE TABLE IF NOT EXISTS appointment_archive (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NOT NULL,
    user_id INT NOT NULL,
    doctor_id INT NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL,
    status ENUM('Pending', 'Approved', 'Cancelled') NOT NULL,
    created_at TIMESTAMP NOT NULL,
    archived_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (doctor_id) REFERENCES doctors(id)
)");

$admin_check = $conn->query("SELECT * FROM users WHERE email='admin@admin.com'");
if($admin_check && $admin_check->num_rows == 0) {
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (name, email, password, role) VALUES ('Admin', 'admin@admin.com', '$admin_password', 'admin')");
}

echo "Database setup completed successfully!";
?>