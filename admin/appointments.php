<?php
include '../includes/config.php';
include '../includes/header.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Only admin can manage appointments
if(isset($_GET['approve'])) { 
    $conn->query("UPDATE appointments SET status='Approved' WHERE id=".(int)$_GET['approve']);
    header("Location: appointments.php");
    exit();
}

if(isset($_GET['reject'])) { 
    $conn->query("UPDATE appointments SET status='Cancelled' WHERE id=".(int)$_GET['reject']);
    header("Location: appointments.php");
    exit();
}

if(isset($_GET['archive'])) {
    $appointment_id = (int)$_GET['archive'];
    $conn->query("INSERT INTO appointment_archive (appointment_id, user_id, doctor_id, date, time, status, created_at)
        SELECT id, user_id, doctor_id, date, time, status, created_at FROM appointments WHERE id=$appointment_id");
    if($conn->affected_rows > 0) {
        $conn->query("DELETE FROM appointments WHERE id=$appointment_id");
    }
    header("Location: appointments.php");
    exit();
}

$data = $conn->query("
SELECT a.id, u.name AS patient, d.name AS doctor, a.date, a.time, a.status
FROM appointments a
JOIN users u ON a.user_id = u.id
JOIN doctors d ON a.doctor_id = d.id
ORDER BY a.date DESC");
?>

<style>
    body { background: #f4f7f6; position: relative; }
    /* Translucent Background */
    body::before {
        content: ""; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background-image: url('https://i.pinimg.com/736x/0c/5b/c1/0c5bc1edfbd2fe8699055464aa0789f8.jpg'); 
        background-size: cover; opacity: 0.05; z-index: -1; pointer-events: none;
    }

    .admin-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.08);
        padding: 25px;
    }

    .table thead { background: #f8f9fa; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; }
    .status-badge { padding: 6px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 600; }
    
    .btn-action { font-size: 0.75rem; padding: 5px 12px; border-radius: 6px; transition: 0.2s; }
    .btn-action:hover { transform: translateY(-2px); }
    
</style>

<div class="container py-5">
    <div class="admin-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold m-0">Appointment Management</h2>
            <a class="btn btn-outline-secondary btn-action" href="archived_appointments.php">View Archive</a>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Date & Time</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($r = $data->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-bold"><?=htmlspecialchars($r['patient'])?></td>
                        <td>Dr. <?=htmlspecialchars($r['doctor'])?></td>
                        <td>
                            <div class="small fw-bold"><?=date('M d, Y', strtotime($r['date']))?></div>
                            <div class="text-muted small"><?=date('h:i A', strtotime($r['time']))?></div>
                        </td>
                        <td>
                            <?php 
                                $class = ($r['status'] == 'Approved') ? 'bg-success' : (($r['status'] == 'Cancelled') ? 'bg-danger' : 'bg-warning');
                            ?>
                            <span class="badge <?=$class?> status-badge">
                                <?=htmlspecialchars($r['status'])?>
                            </span>
                        </td>
                        <td class="text-end">
                            <a class="btn btn-outline-success btn-action" href="?approve=<?=$r['id']?>">Approve</a>
                            <a class="btn btn-outline-warning btn-action" href="?reject=<?=$r['id']?>">Reject</a>
                            <a class="btn btn-outline-secondary btn-action" href="?archive=<?=$r['id']?>" onclick="return confirm('Archive this appointment record?')">Archive</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>