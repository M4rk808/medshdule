<?php
include '../includes/config.php';
include '../includes/header.php';

if(!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

$id = (int)$_SESSION['user']['id'];
$message = '';

// Handle Archive Request
if(isset($_GET['delete_id'])) {
    $appointment_id = (int)$_GET['delete_id'];
    
    // Security: Ensure user owns the appointment
    $stmt = $conn->prepare("INSERT INTO appointment_archive (appointment_id, user_id, doctor_id, date, time, status, created_at)
        SELECT id, user_id, doctor_id, date, time, 'Cancelled', created_at FROM appointments WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $appointment_id, $id);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("DELETE FROM appointments WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $appointment_id, $id);
    if($stmt->execute()) {
        $message = '<div class="alert alert-success shadow-sm border-0"><i class="bi bi-check-circle me-2"></i>Appointment removed successfully.</div>';
    } else {
        $message = '<div class="alert alert-danger shadow-sm border-0">Error processing your request.</div>';
    }
    $stmt->close();
    
    header("Location: appointments.php");
    exit();
}

$result = $conn->query("
SELECT a.*, d.name as doctor, d.specialization
FROM appointments a
JOIN doctors d ON a.doctor_id = d.id
WHERE a.user_id = $id
ORDER BY a.date DESC, a.time DESC");
?>

<style>
    /* Background Image Container */
    body { 
        background-color: #f4f7f6;
        margin: 0;
        padding: 0;
        position: relative;
    }

    /* The overlay layer */
    body::before {
        content: "";
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        /* Replace this URL with your medical-themed background image */
        background-image: url('https://i.pinimg.com/736x/0c/5b/c1/0c5bc1edfbd2fe8699055464aa0789f8.jpg'); 
        background-size: cover;
        background-position: center;
        opacity: 0.05; /* Adjust this for more or less transparency */
        z-index: -1;
        pointer-events: none;
    }

    .page-header {
        margin-bottom: 2rem;
        border-left: 5px solid #0d6efd;
        padding-left: 15px;
    }
    .appointments-card {
        background: rgba(255, 255, 255, 0.9); /* Slightly transparent white card */
        backdrop-filter: blur(10px); /* Modern frosted glass effect */
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 12px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.05);
        padding: 10px;
    }
    
    /* Rest of your styles... */
    .table { margin-bottom: 0; vertical-align: middle; }
    .table thead th {
        background-color: rgba(248, 249, 250, 0.5);
        border: none;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1.2px;
        color: #adb5bd;
        padding: 15px;
    }
    .table tbody td { padding: 20px 15px; color: #495057; border-bottom: 1px solid rgba(0,0,0,0.05); }
    .doctor-name { font-weight: 700; color: #2c3e50; display: block; }
    .specialty-tag { font-size: 0.75rem; background: rgba(238, 242, 247, 0.8); padding: 2px 8px; border-radius: 4px; color: #5a67d8; }
    
    .status-pill {
        padding: 5px 12px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
    }
    
    .btn-delete {
        color: white;
        background: #dc3545;
        border: 1px solid #dc3545;
        padding: 6px 16px;
        border-radius: 6px;
        display: inline-block;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 600;
    }
    .btn-delete:hover { 
        background: #bb2d3b;
        border-color: #bb2d3b;
        color: white;
        text-decoration: none;
    }
</style>
<div class="container py-5">
    
    <?php echo $message; ?>

    <div class="d-flex justify-content-between align-items-end mb-4">
        <div class="page-header">
            <h2 class="fw-bold m-0 text-dark">My Appointments</h2>
            <p class="text-muted m-0 small">Manage your upcoming healthcare visits</p>
        </div>
        <a href="book.php" class="btn btn-primary px-4 fw-600 shadow-sm rounded-pill">
            + New Appointment
        </a>
    </div>

    <?php if($result->num_rows > 0): ?>
        <div class="appointments-card">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Medical Provider</th>
                            <th>Schedule</th>
                            <th>Status</th>
                            <th class="text-end">Cancel</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($r = $result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <span class="doctor-name">Dr. <?php echo htmlspecialchars($r['doctor']); ?></span>
                                <span class="specialty-tag"><?php echo htmlspecialchars($r['specialization']); ?></span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?php echo date('D, M d', strtotime($r['date'])); ?></div>
                                <div class="small text-muted"><?php echo date('h:i A', strtotime($r['time'])); ?></div>
                            </td>
                            <td>
                                <?php 
                                    $statusColor = '#f59e0b'; // Warning
                                    $statusBg = '#fffbeb';
                                    if($r['status'] == 'Approved') { $statusColor = '#10b981'; $statusBg = '#ecfdf5'; }
                                    if($r['status'] == 'Cancelled') { $statusColor = '#ef4444'; $statusBg = '#fef2f2'; }
                                ?>
                                <span class="status-pill" style="color: <?php echo $statusColor; ?>; background: <?php echo $statusBg; ?>;">
                                    <?php echo htmlspecialchars($r['status']); ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="?delete_id=<?php echo $r['id']; ?>" 
                                   class="btn-delete" 
                                   onclick="return confirm('Remove this appointment record?');">
                                   Cancel
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-5 bg-white rounded-4 shadow-sm">
            <p class="text-muted">No appointments scheduled.</p>
            <a href="book.php" class="btn btn-outline-primary btn-sm">Schedule Now</a>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>