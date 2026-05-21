<?php
include '../includes/config.php';
include '../includes/header.php';

// Check if user is logged in and is doctor
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'doctor') {
    header("Location: ../auth/login.php");
    exit();
}

$doctor_id = $_SESSION['user']['doctor_id'];
$message = '';

// Handle Approve Request
if(isset($_GET['approve'])) {
    $appointment_id = (int)$_GET['approve'];
    
    $stmt = $conn->prepare("UPDATE appointments SET status='Approved' WHERE id = ? AND doctor_id = ?");
    $stmt->bind_param("ii", $appointment_id, $doctor_id);
    
    if($stmt->execute()) {
        $message = '<div class="alert alert-success alert-dismissible fade show" role="alert">Appointment approved successfully!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } else {
        $message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Error approving appointment.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
    $stmt->close();
    
    header("Location: appointments.php");
    exit();
}

// Handle Reject Request
if(isset($_GET['reject'])) {
    $appointment_id = (int)$_GET['reject'];
    
    $stmt = $conn->prepare("UPDATE appointments SET status='Cancelled' WHERE id = ? AND doctor_id = ?");
    $stmt->bind_param("ii", $appointment_id, $doctor_id);
    
    if($stmt->execute()) {
        $message = '<div class="alert alert-warning alert-dismissible fade show" role="alert">Appointment rejected.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } else {
        $message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Error rejecting appointment.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
    $stmt->close();
    
    header("Location: appointments.php");
    exit();
}

if(isset($_GET['archive'])) {
    $appointment_id = (int)$_GET['archive'];
    $stmt = $conn->prepare("INSERT INTO appointment_archive (appointment_id, user_id, doctor_id, date, time, status, created_at)
        SELECT id, user_id, doctor_id, date, time, status, created_at FROM appointments WHERE id = ? AND doctor_id = ?");
    $stmt->bind_param("ii", $appointment_id, $doctor_id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM appointments WHERE id = ? AND doctor_id = ?");
    $stmt->bind_param("ii", $appointment_id, $doctor_id);
    if($stmt->execute()) {
        $message = '<div class="alert alert-secondary alert-dismissible fade show" role="alert">Appointment archived successfully.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } else {
        $message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Error archiving appointment.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
    $stmt->close();
    
    header("Location: appointments.php");
    exit();
}

// Get doctor's appointments
$stmt = $conn->prepare("
SELECT a.id, u.name as patient, u.email as patient_email, a.date, a.time, a.status
FROM appointments a
JOIN users u ON a.user_id = u.id
WHERE a.doctor_id = ?
ORDER BY a.date DESC, a.time DESC");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

// Get statistics
$stmt = $conn->prepare("SELECT COUNT(*) as total FROM appointments WHERE doctor_id = ? AND archived = 0");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$total = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as pending FROM appointments WHERE doctor_id = ? AND archived = 0 AND status = 'Pending'");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$pending = $stmt->get_result()->fetch_assoc()['pending'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as approved FROM appointments WHERE doctor_id = ? AND archived = 0 AND status = 'Approved'");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$approved = $stmt->get_result()->fetch_assoc()['approved'];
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

    .doctor-header {
        margin-bottom: 30px;
    }

    .doctor-header h1 {
        font-size: 32px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 20px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(12px);
        border-left: 4px solid #0d6efd;
        border-radius: 10px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .stat-value {
        font-size: 36px;
        font-weight: 700;
        color: #0d6efd;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 14px;
        color: #6b7280;
        font-weight: 600;
        text-transform: uppercase;
    }

    .appointments-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 15px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        padding: 25px;
    }

    .appointments-card h2 {
        font-size: 24px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 25px;
    }

    .table {
        margin-bottom: 0;
    }

    .table thead th {
        background: #f8f9fa;
        border: none;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 1px;
        color: #6b7280;
        padding: 12px;
        font-weight: 600;
    }

    .table tbody td {
        padding: 15px 12px;
        border-bottom: 1px solid #e9ecef;
        color: #495057;
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
    }

    .status-pending {
        background-color: #fff3cd;
        color: #856404;
    }

    .status-approved {
        background-color: #d4edda;
        color: #155724;
    }

    .status-cancelled {
        background-color: #f8d7da;
        color: #721c24;
    }

    .btn-action {
        font-size: 12px;
        padding: 6px 12px;
        border-radius: 6px;
        margin-right: 5px;
        transition: all 0.3s;
    }

    .btn-approve {
        background-color: #28a745;
        color: white;
        border: none;
    }

    .btn-approve:hover {
        background-color: #218838;
        text-decoration: none;
        color: white;
    }

    .btn-reject {
        background-color: #dc3545;
        color: white;
        border: none;
    }

    .btn-reject:hover {
        background-color: #c82333;
        text-decoration: none;
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #6b7280;
    }

    .empty-state-icon {
        font-size: 48px;
        margin-bottom: 15px;
    }

    .empty-state h3 {
        font-size: 18px;
        color: #1a1a1a;
        margin-bottom: 10px;
    }
</style>

<div class="doctor-container">
    <?php echo $message; ?>

    <div class="doctor-header">
        <h1>👨‍⚕️ Doctor Dashboard</h1>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value"><?php echo $total; ?></div>
            <div class="stat-label">Total Appointments</div>
        </div>
        <div class="stat-card">
            <div class="stat-value" style="color: #ffc107;"><?php echo $pending; ?></div>
            <div class="stat-label">Pending Approvals</div>
        </div>
        <div class="stat-card">
            <div class="stat-value" style="color: #28a745;"><?php echo $approved; ?></div>
            <div class="stat-label">Approved</div>
        </div>
    </div>

    <div class="appointments-card">
        <h2>📋 My Appointments</h2>

        <?php if($result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Email</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-bold"><?php echo htmlspecialchars($row['patient']); ?></td>
                                <td><?php echo htmlspecialchars($row['patient_email']); ?></td>
                                <td><?php echo date('M d, Y', strtotime($row['date'])); ?></td>
                                <td><?php echo date('h:i A', strtotime($row['time'])); ?></td>
                                <td>
                                    <?php 
                                        $status_class = 'status-pending';
                                        if($row['status'] == 'Approved') $status_class = 'status-approved';
                                        elseif($row['status'] == 'Cancelled') $status_class = 'status-cancelled';
                                    ?>
                                    <span class="status-badge <?php echo $status_class; ?>">
                                        <?php echo htmlspecialchars($row['status']); ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <?php if($row['status'] == 'Pending'): ?>
                                        <a href="?approve=<?php echo $row['id']; ?>" class="btn btn-action btn-approve">Approve</a>
                                        <a href="?reject=<?php echo $row['id']; ?>" class="btn btn-action btn-reject">Reject</a>
                                <?php elseif($row['status'] == 'Approved'): ?>
                                        <a href="?archive=<?php echo $row['id']; ?>" class="btn btn-action btn-outline-secondary">Archive</a>
                                <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">📭</div>
                <h3>No Appointments</h3>
                <p>You don't have any appointments yet.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
