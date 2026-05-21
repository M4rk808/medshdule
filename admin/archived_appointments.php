<?php
include '../includes/config.php';
include '../includes/header.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$data = $conn->query(
    "SELECT aa.id, aa.appointment_id, u.name AS patient, d.name AS doctor, aa.date, aa.time, aa.status, aa.archived_at
     FROM appointment_archive aa
     JOIN users u ON aa.user_id = u.id
     JOIN doctors d ON aa.doctor_id = d.id
     ORDER BY aa.archived_at DESC"
);
?>

<style>
    body { background: #f4f7f6; position: relative; }
    body::before {
        content: "";
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url('https://i.pinimg.com/736x/0c/5b/c1/0c5bc1edfbd2fe8699055464aa0789f8.jpg');
        background-size: cover;
        opacity: 0.05;
        z-index: -1;
        pointer-events: none;
    }

    .admin-card {
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.08);
        padding: 25px;
    }

    .table thead { background: #f8f9fa; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; }
    .status-badge { padding: 6px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 600; }
    .btn-action { font-size: 0.75rem; padding: 5px 12px; border-radius: 6px; transition: 0.2s; }
    .btn-action:hover { transform: translateY(-2px); }
    .top-links { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px; }
    .top-links .btn-secondary { background: #6c757d; color: white; border: 1px solid #6c757d; }
    .top-links .btn-secondary:hover { background: #5a6268; }
</style>

<div class="container py-5">
    <div class="admin-card">
        <div class="top-links">
            <h2 class="fw-bold mb-0">Archived Appointments</h2>
            <div>
                <a class="btn btn-secondary btn-action" href="appointments.php">Back to Active Appointments</a>
                <a class="btn btn-outline-primary btn-action" href="dashboard.php">Admin Dashboard</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Date & Time</th>
                        <th>Status</th>
                        <th>Archived</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($data && $data->num_rows > 0): ?>
                        <?php while($row = $data->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-bold"><?=htmlspecialchars($row['patient'])?></td>
                            <td>Dr. <?=htmlspecialchars($row['doctor'])?></td>
                            <td>
                                <div class="small fw-bold"><?=date('M d, Y', strtotime($row['date']))?></div>
                                <div class="text-muted small"><?=date('h:i A', strtotime($row['time']))?></div>
                            </td>
                            <td>
                                <?php
                                    $class = ($row['status'] == 'Approved') ? 'bg-success' : (($row['status'] == 'Cancelled') ? 'bg-danger' : 'bg-warning');
                                ?>
                                <span class="badge <?=$class?> status-badge"><?=htmlspecialchars($row['status'])?></span>
                            </td>
                            <td><?=date('M d, Y h:i A', strtotime($row['archived_at']))?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No archived appointments found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>