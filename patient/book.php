<?php
include '../includes/config.php';
include '../includes/header.php';

// Check if user is logged in
if(!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit();
}

$message = '';
$doctors = $conn->query("SELECT * FROM doctors ORDER BY name");

if(isset($_POST['book'])){
    $user = $_SESSION['user']['id'];
    $doctor = (int)$_POST['doctor'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    if(empty($date) || empty($time) || $doctor <= 0) {
        $message = '<div class="alert alert-warning shadow-sm">Please fill in all fields.</div>';
    } else {
        $appointment_datetime = $date . ' ' . $time;
        $current_datetime = date('Y-m-d H:i:s');

        if($appointment_datetime <= $current_datetime) {
            $message = '<div class="alert alert-danger shadow-sm border-0">Please select a future date and time.</div>';
        } else {
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM appointments WHERE doctor_id = ? AND date = ? AND time = ? AND status != 'Cancelled'");
            $stmt->bind_param("iss", $doctor, $date, $time);
            $stmt->execute();
            $result = $stmt->get_result();
            $count = $result->fetch_assoc()['count'];
            $stmt->close();

            if($count > 0) {
                $message = '<div class="alert alert-warning shadow-sm border-0">This time slot is already booked. Please choose a different time.</div>';
            } else {
                $stmt = $conn->prepare("INSERT INTO appointments (user_id, doctor_id, date, time) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("iiss", $user, $doctor, $date, $time);

                if($stmt->execute()) {
                    $message = '<div class="alert alert-success shadow-sm border-0"><strong>Success!</strong> Appointment booked. Please wait for approval.</div>';
                } else {
                    $message = '<div class="alert alert-danger shadow-sm border-0">Error booking appointment.</div>';
                }
                $stmt->close();
            }
        }
    }
}
?>

<style>
    body { 
        background-color: #f8f9fa;
        position: relative;
    }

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
        opacity: 0.05; s
        z-index: -1;
        pointer-events: none;
    }

    .booking-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        overflow: hidden;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(5px);
    }
    
    .booking-header {
        background: linear-gradient(135deg, #0d6efd 0%, #004fb0 100%);
        color: white;
        padding: 40px;
        text-align: center;
    }
    
    .form-section { 
        padding: 40px; 
        background: transparent;
    }

    .form-label { font-weight: 600; color: #495057; }
    
    .form-control {
        border-radius: 8px;
        padding: 12px;
        border: 1px solid #ced4da;
        transition: all 0.3s;
    }
    
    .form-control:focus {
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        border-color: #0d6efd;
    }
    
    .btn-book {
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: transform 0.2s;
    }
    
    .btn-book:hover { transform: translateY(-2px); }
    
    .icon-box {
        font-size: 2rem;
        margin-bottom: 10px;
        opacity: 0.9;
    }
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            
            <?php echo $message; ?>

            <div class="card booking-card">
                <div class="booking-header">
                    <div class="icon-box">📅</div>
                    <h2 class="fw-bold">Book Your Appointment</h2>
                    <p class="mb-0 opacity-75">Schedule a visit with our specialists in just a few clicks.</p>
                </div>

                <div class="form-section">
                    <form method="POST" class="needs-validation">
                        
                        <div class="mb-4">
                            <label for="doctor" class="form-label">Consulting Doctor</label>
                            <div class="input-group">
                                <select class="form-select form-control" name="doctor" id="doctor" required>
                                    <option value="" selected disabled>Choose your specialist...</option>
                                    <?php while($d = $doctors->fetch_assoc()): ?>
                                        <option value="<?php echo $d['id']; ?>">
                                            Dr. <?php echo htmlspecialchars($d['name']); ?> 
                                            — <?php echo htmlspecialchars($d['specialization']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="date" class="form-label">Preferred Date</label>
                                <input class="form-control" type="date" name="date" id="date" 
                                       min="<?php echo date('Y-m-d'); ?>" required>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="time" class="form-label">Preferred Time</label>
                                <input class="form-control" type="time" name="time" id="time" required>
                            </div>
                        </div>

                        <hr class="my-4 opacity-50">

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="dashboard.php" class="btn btn-light btn-book border px-4 me-md-2">Cancel</a>
                            <button type="submit" class="btn btn-primary btn-book shadow-sm px-5" name="book">
                                Confirm Booking
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>