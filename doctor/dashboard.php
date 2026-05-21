<?php
include '../includes/config.php';
include '../includes/header.php';

// Check if user is logged in and is doctor
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'doctor') {
    header("Location: ../auth/login.php");
    exit();
}

$doctor_id = $_SESSION['user']['doctor_id'];

// Get doctor info
$stmt = $conn->prepare("SELECT d.name, d.specialization FROM doctors d WHERE d.id = ?");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$doctor = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Get statistics
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM appointments WHERE doctor_id = ?");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$total = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as pending FROM appointments WHERE doctor_id = ? AND status = 'Pending'");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$pending = $stmt->get_result()->fetch_assoc()['pending'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as approved FROM appointments WHERE doctor_id = ? AND status = 'Approved'");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$approved = $stmt->get_result()->fetch_assoc()['approved'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as cancelled FROM appointments WHERE doctor_id = ? AND status = 'Cancelled'");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$cancelled = $stmt->get_result()->fetch_assoc()['cancelled'];
$stmt->close();
?>

<style>
    body {
        background: #f4f7f6;
        position: relative;
    }

    body::before {
        content: "";
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background-image: url('https://i.pinimg.com/736x/0c/5b/c1/0c5bc1edfbd2fe8699055464aa0789f8.jpg'); 
        background-size: cover;
        opacity: 0.06;
        z-index: -1;
    }

    .doctor-container {
        max-width: 1200px;
        margin: auto;
        padding: 40px 20px;
    }

    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
    }

    .doctor-info h1 {
        font-size: 32px;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0;
    }

    .doctor-info p {
        color: #6b7280;
        margin: 5px 0 0 0;
        font-size: 14px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(12px);
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        border-left: 4px solid;
    }

    .stat-card.total {
        border-left-color: #0d6efd;
    }

    .stat-card.pending {
        border-left-color: #ffc107;
    }

    .stat-card.approved {
        border-left-color: #28a745;
    }

    .stat-card.cancelled {
        border-left-color: #dc3545;
    }

    .stat-value {
        font-size: 36px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 14px;
        color: #6b7280;
        font-weight: 600;
        text-transform: uppercase;
    }

    .quick-link {
        display: inline-block;
        background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
        color: white;
        padding: 12px 30px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: transform 0.3s;
    }

    .quick-link:hover {
        transform: translateY(-2px);
        color: white;
        text-decoration: none;
    }

    .dashboard-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 15px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        padding: 30px;
        margin-top: 30px;
    }

    .dashboard-card h2 {
        font-size: 24px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 20px;
    }

    .quick-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
    }

    .action-button {
        background: white;
        border: 2px solid #e9ecef;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
        text-decoration: none;
        color: #1a1a1a;
        transition: all 0.3s;
        font-weight: 600;
    }

    .action-button:hover {
        border-color: #0d6efd;
        background: #f0f6ff;
        text-decoration: none;
        color: #0d6efd;
    }

    .action-icon {
        font-size: 28px;
        display: block;
        margin-bottom: 10px;
    }
</style>

<div class="doctor-container">
    <div class="dashboard-header">
        <div class="doctor-info">
            <h1>Dr. <?php echo htmlspecialchars($doctor['name']); ?></h1>
            <p><?php echo htmlspecialchars($doctor['specialization']); ?> • Doctor Dashboard</p>
        </div>
        <a href="appointments.php" class="quick-link">View My Appointments →</a>
    </div>

    <div class="stats-grid">
        <div class="stat-card total">
            <div class="stat-value" style="color: #0d6efd;"><?php echo $total; ?></div>
            <div class="stat-label">Total Appointments</div>
        </div>
        <div class="stat-card pending">
            <div class="stat-value" style="color: #ffc107;"><?php echo $pending; ?></div>
            <div class="stat-label">Pending Approvals</div>
        </div>
        <div class="stat-card approved">
            <div class="stat-value" style="color: #28a745;"><?php echo $approved; ?></div>
            <div class="stat-label">Approved</div>
        </div>
        <div class="stat-card cancelled">
            <div class="stat-value" style="color: #dc3545;"><?php echo $cancelled; ?></div>
            <div class="stat-label">Cancelled</div>
        </div>
    </div>

    <div class="dashboard-card">
        <h2>⚡ Quick Actions</h2>
        <div class="quick-actions">
            <a href="appointments.php" class="action-button">
                <span class="action-icon">📋</span>
                View All Appointments
            </a>
            <a href="appointments.php?status=pending" class="action-button">
                <span class="action-icon">⏳</span>
                Pending Approvals
            </a>
            <a href="../doctor/profile.php" class="action-button">
                <span class="action-icon">👤</span>
                My Profile
            </a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
