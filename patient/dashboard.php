<?php
include '../includes/config.php';
include '../includes/header.php';

if(!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];
$total = $conn->query("SELECT COUNT(*) as c FROM appointments WHERE user_id = $user_id")->fetch_assoc()['c'];
$pending = $conn->query("SELECT COUNT(*) as c FROM appointments WHERE user_id = $user_id AND status = 'Pending'")->fetch_assoc()['c'];
$approved = $conn->query("SELECT COUNT(*) as c FROM appointments WHERE user_id = $user_id AND status = 'Approved'")->fetch_assoc()['c'];
?>

<style>
    body { 
        background: #f4f7f6; 
        position: relative;
    }
    /* Translucent Background Image */
    body::before {
        content: "";
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background-image: url('https://i.pinimg.com/736x/0c/5b/c1/0c5bc1edfbd2fe8699055464aa0789f8.jpg'); 
        background-size: cover;
        opacity: 0.06;
        z-index: -1;
    }

    .dashboard-card {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 20px;
        transition: transform 0.3s ease;
    }
    .dashboard-card:hover { transform: translateY(-5px); }
    .stat-number { font-size: 2.5rem; font-weight: 800; color: #0d6efd; }
    
    .action-btn {
        padding: 12px 25px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s;
    }
</style>

<div class="container py-5">
    <div class="mb-5">
        <h2 class="fw-bold">Welcome back, <?php echo htmlspecialchars($_SESSION['user']['name']); ?>!</h2>
        <p class="text-muted">Here is a quick overview of your health appointments.</p>
    </div>

    <div class="row g-4 mb-5">
        <?php 
        $stats = [
            ['count' => $total, 'label' => 'Total Bookings', 'color' => '#0d6efd'],
            ['count' => $pending, 'label' => 'Pending', 'color' => '#ffc107'],
            ['count' => $approved, 'label' => 'Approved Bookings', 'color' => '#198754']
        ];
        foreach($stats as $s): ?>
            <div class="col-md-4">
                <div class="card dashboard-card p-4 shadow-sm text-center">
                    <div class="stat-number" style="color: <?php echo $s['color']; ?>;"><?php echo $s['count']; ?></div>
                    <p class="text-muted mb-0 fw-medium"><?php echo $s['label']; ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="d-flex flex-wrap gap-3">
        <a class="btn btn-primary action-btn shadow-sm" href="book.php">
            <i class="bi bi-calendar-plus"></i> Book New Appointment
        </a>
        <a class="btn btn-outline-primary action-btn" href="appointments.php">
            <i class="bi bi-list-check"></i> View My History
        </a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>