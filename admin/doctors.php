<?php
include '../includes/config.php';
include '../includes/header.php';

// Check if admin
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$message = "";

/* ADD DOCTOR */
if(isset($_POST['add'])){
    $name = trim($_POST['name']);
    $spec = trim($_POST['spec']);
    $phone = trim($_POST['phone']);
    if(empty($name) || empty($spec) || empty($phone)){
        $message = "<div class='alert danger'>Please fill in all fields.</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO doctors(name,specialization,phone) VALUES(?,?,?)");
        $stmt->bind_param("sss", $name, $spec, $phone);
        if($stmt->execute()){
            $message = "<div class='alert success'>Doctor added successfully!</div>";
        } else {
            $message = "<div class='alert danger'>Error adding doctor</div>";
        }
        $stmt->close();
    }
}

/* DELETE DOCTOR (New) */
if(isset($_GET['delete_id'])){
    $del_id = (int)$_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM doctors WHERE id = ?");
    $stmt->bind_param("i", $del_id);
    if($stmt->execute()){
        $message = "<div class='alert success'>Doctor removed successfully!</div>";
    } else {
        $message = "<div class='alert danger'>Cannot delete: This doctor may have existing appointments.</div>";
    }
    $stmt->close();
}

$docs = $conn->query("SELECT * FROM doctors ORDER BY name");
?>

<style>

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
        opacity: 0.05;
        z-index: -1;
        pointer-events: none;

    }

    .container {

        max-width: 1100px;
        margin: auto;
        padding: 40px 20px;

    }

    h2 {

        color: #2f4f54;
        margin-bottom: 20px;
    }
    .alert {

        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(5px);

    }
    .form-card {

        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(8px);
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        border: 1px solid rgba(255, 255, 255, 0.5);
        margin-bottom: 30px;

    }
    input {

        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        margin-bottom: 15px;
        font-size: 14px;

    }
    input:focus {

        outline: none;
        border-color: #10b981;

    }
    .btn {

        padding: 10px 18px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        color: white;
        cursor: pointer;
        transition: 0.2s;

    }

    .btn-success { background: #10b981; }
    .btn-success:hover { background: #059669; }
    .doctor-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;

    }
    .doctor-card {

        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(5px);
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        transition: 0.3s;
        border: 1px solid rgba(255, 255, 255, 0.5);

    }

    .doctor-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.12);

    }

    .doctor-name {
        font-size: 18px;
        font-weight: 600;
        color: #111;
        margin-bottom: 5px;

    }
    .doctor-spec {
        font-size: 14px;
        color: #6b7280;
        margin-bottom: 8px;
    }
    
    .doctor-phone {
        font-size: 13px;
        color: #059669;
        font-weight: 500;
        margin-bottom: 12px;
    }

</style>

<div class="container">
    <h2>Doctor Management</h2>
    <?php echo $message; ?>

    <div class="form-card">
        <h3>Add Doctor</h3>
        <form method="POST">
            <input type="text" name="name" placeholder="Doctor Name" required>
            <input type="text" name="spec" placeholder="Specialization" required>
            <input type="tel" name="phone" placeholder="Phone Number" required>
            <button class="btn btn-success" name="add">Add Doctor</button>
        </form>
    </div>

    <h3>Doctor List</h3>
    <div class="doctor-grid">
        <?php if($docs->num_rows > 0): ?>
            <?php while($d = $docs->fetch_assoc()): ?>
                <div class="doctor-card">
                    <div class="doctor-name">👨‍⚕️ <?php echo htmlspecialchars($d['name']); ?></div>
                    <div class="doctor-spec"><?php echo htmlspecialchars($d['specialization']); ?></div>
                    <div class="doctor-phone">📱 <?php echo htmlspecialchars($d['phone'] ?? 'N/A'); ?></div>
                    
                    <a href="?delete_id=<?php echo $d['id']; ?>" 
                       class="btn-delete-card" 
                       onclick="return confirm('Delete this doctor record?');">
                       <button class="btn btn-danger">
                           <i class="bi bi-trash"></i> Remove Doctor
                       </button>
                    </a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No doctors found. Add some doctors above.</p>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>