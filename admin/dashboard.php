<?php
include '../includes/config.php';
include '../includes/header.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Get some statistics
$doctor_count = $conn->query("SELECT COUNT(*) as count FROM doctors")->fetch_assoc()['count'];
$appointment_count = $conn->query("SELECT COUNT(*) as count FROM appointments")->fetch_assoc()['count'];
$pending_count = $conn->query("SELECT COUNT(*) as count FROM appointments WHERE status='Pending'")->fetch_assoc()['count'];
$user_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='patient'")->fetch_assoc()['count'];
?>

<style>
    /* 1. Base body styling */
    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f4f6f9;
        margin: 0;
        position: relative;
    }

    /* 2. Translucent background overlay */
    body::before {
        content: "";
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url('https://i.pinimg.com/736x/0c/5b/c1/0c5bc1edfbd2fe8699055464aa0789f8.jpg');
        background-size: cover;
        background-position: center;
        opacity: 0.05; /* Subtle watermark effect */
        z-index: -1;
        pointer-events: none;
    }

    .admin-container {
        max-width: 1200px;
        margin: auto;
        padding: 40px 20px;
    }

    .admin-header {
        margin-bottom: 30px;
        background: rgba(255, 255, 255, 0.6);
        padding: 20px;
        border-radius: 15px;
        backdrop-filter: blur(5px);
    }

    .admin-header h2 {
        font-weight: 700;
        color: #2f4f54;
        margin-bottom: 5px;
    }

    .admin-header p {
        color: #4b5563;
        font-size: 16px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 20px;
        margin-bottom: 35px;
    }

    .stat-card {
        padding: 25px;
        border-radius: 12px;
        color: white;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
        transition: 0.3s;
        text-align: center;
        background-blend-mode: multiply;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.15);
    }

    .stat-number {
        font-size: 36px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 15px;
        opacity: 0.9;
    }

    /* Gradient definitions */
    .card-doctors { background: linear-gradient(135deg, #3b82f6, #2563eb); }
    .card-patients { background: linear-gradient(135deg, #10b981, #059669); }
    .card-appointments { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .card-pending { background: linear-gradient(135deg, #ef4444, #dc2626); }

    .admin-actions {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .admin-btn {
        padding: 12px 22px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        color: #000000;
        transition: 0.3s;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .btn-doctors { background: #3b82f6; }
    .btn-appointments { background: #f59e0b; }
    .btn-logout { background: #ef4444; }

    .admin-btn:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }
</style>

<div class="admin-container">

<div class="admin-header">
<h2>Admin Dashboard</h2>
<p>Welcome back, <?php echo htmlspecialchars($_SESSION['user']['name']); ?></p>
</div>

<div class="stats-grid">

<div class="stat-card card-doctors">
<div class="stat-number"><?php echo $doctor_count; ?></div>
<div class="stat-label">Total Doctors</div>
</div>

<div class="stat-card card-patients">
<div class="stat-number"><?php echo $user_count; ?></div>
<div class="stat-label">Total Patients</div>
</div>

<div class="stat-card card-appointments">
<div class="stat-number"><?php echo $appointment_count; ?></div>
<div class="stat-label">Total Appointments</div>
</div>

<div class="stat-card card-pending">
<div class="stat-number"><?php echo $pending_count; ?></div>
<div class="stat-label">Pending Appointments</div>
</div>

</div>

<div class="admin-actions">
<a class="admin-btn btn-doctors" href="doctors.php">👨‍⚕️ Manage Doctors</a>
<a class="admin-btn btn-appointments" href="appointments.php">📅 Manage Appointments</a>
<a class="admin-btn btn-archive" href="archived_appointments.php">🗄️ View Archive</a>
<a class="admin-btn btn-logout" href="../auth/logout.php">🚪 Logout</a>
</div>

</div>

<?php include '../includes/footer.php'; ?>