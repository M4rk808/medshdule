<?php
include '../includes/config.php';
include '../includes/header.php';

// Check if user is logged in and is admin
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];
$message = '';

// Fetch current admin data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Get some statistics
$doctor_count = $conn->query("SELECT COUNT(*) as count FROM doctors")->fetch_assoc()['count'];
$appointment_count = $conn->query("SELECT COUNT(*) as count FROM appointments")->fetch_assoc()['count'];
$user_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='patient'")->fetch_assoc()['count'];

// Handle profile update
if(isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $current_password = $_POST['current_password'];
    
    // Validate fields
    if(empty($name)) {
        $message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Name cannot be empty.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } elseif(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Please enter a valid email address.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } elseif(!password_verify($current_password, $user['password'])) {
        $message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Current password is incorrect.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } else {
        // Check if email already exists (for other users)
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $check_stmt->bind_param("si", $email, $user_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if($check_result->num_rows > 0) {
            $message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Email already exists.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        } else {
            // Update user profile
            $update_stmt = $conn->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
            $update_stmt->bind_param("ssi", $name, $email, $user_id);
            
            if($update_stmt->execute()) {
                // Update session
                $_SESSION['user']['name'] = $name;
                $_SESSION['user']['email'] = $email;
                $user['name'] = $name;
                $user['email'] = $email;
                $message = '<div class="alert alert-success alert-dismissible fade show" role="alert">Profile updated successfully!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
            } else {
                $message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Error updating profile.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
            }
            $update_stmt->close();
        }
        $check_stmt->close();
    }
}

// Handle password change
if(isset($_POST['change_password'])) {
    $current_password = $_POST['current_password_pwd'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if(empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">All password fields are required.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } elseif(!password_verify($current_password, $user['password'])) {
        $message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Current password is incorrect.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } elseif($new_password !== $confirm_password) {
        $message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">New password and confirmation do not match.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } elseif(strlen($new_password) < 6) {
        $message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Password must be at least 6 characters long.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $pwd_stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $pwd_stmt->bind_param("si", $hashed_password, $user_id);
        
        if($pwd_stmt->execute()) {
            $message = '<div class="alert alert-success alert-dismissible fade show" role="alert">Password changed successfully!<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        } else {
            $message = '<div class="alert alert-danger alert-dismissible fade show" role="alert">Error changing password.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        }
        $pwd_stmt->close();
    }
}
?>

<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f4f6f9;
        margin: 0;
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
        opacity: 0.05;
        z-index: -1;
        pointer-events: none;
    }

    .profile-container {
        max-width: 900px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .profile-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 15px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        padding: 40px;
        margin-bottom: 30px;
    }

    .profile-header {
        text-align: center;
        margin-bottom: 40px;
        padding-bottom: 20px;
        border-bottom: 2px solid #e9ecef;
    }

    .profile-avatar {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #3700fc 0%, #f5576c 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 45px;
        margin: 0 auto 20px;
        box-shadow: 0 4px 15px rgba(245, 87, 108, 0.4);
    }

    .profile-header h1 {
        font-size: 28px;
        font-weight: 700;
        color: #1a1a1a;
        margin: 10px 0 5px;
    }

    .profile-header p {
        color: #6b7280;
        font-size: 14px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }

    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
    }

    .stat-value {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 12px;
        opacity: 0.9;
        text-transform: uppercase;
        font-weight: 600;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
    }

    .form-control {
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 10px 15px;
        font-size: 14px;
        transition: all 0.3s;
    }

    .form-control:focus {
        border-color: #39228f;
        box-shadow: 0 0 0 3px rgba(245, 87, 108, 0.1);
    }

    .btn-primary {
        background: linear-gradient(135deg, #4130a2 0%, #2600ff 100%);
        border: none;
        border-radius: 8px;
        padding: 10px 30px;
        font-weight: 600;
        transition: all 0.3s;
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(245, 87, 108, 0.3);
        color: white;
    }

    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 30px;
    }

    .info-item {
        padding: 15px;
        background: #f9fafb;
        border-radius: 8px;
        border-left: 4px solid #f5576c;
    }

    .info-item-label {
        font-size: 12px;
        color: #6b7280;
        text-transform: uppercase;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .info-item-value {
        font-size: 16px;
        color: #1a1a1a;
        font-weight: 600;
    }

    .back-link {
        display: inline-block;
        margin-bottom: 20px;
        color: #5b32bc;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
    }

    .back-link:hover {
        text-decoration: underline;
    }

    .divider {
        margin: 40px 0;
        border-top: 2px solid #e9ecef;
    }

    h4 {
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 20px;
    }
</style>

<div class="profile-container">
    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
    
    <?php echo $message; ?>
    
    <div class="profile-card">
        <div class="profile-header">
            <div class="profile-avatar"><img src="https://img.freepik.com/premium-photo/beautiful-woman-doctor-wearing-white-coat-isolated-background-hd_812426-143523.jpg" alt="Profile Image" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;"></div>
            <h1><?php echo htmlspecialchars($user['name']); ?></h1>
            <p>Administrator Profile</p>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value"><?php echo $doctor_count; ?></div>
                    <div class="stat-label">Doctors</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?php echo $user_count; ?></div>
                    <div class="stat-label">Patients</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?php echo $appointment_count; ?></div>
                    <div class="stat-label">Appointments</div>
                </div>
            </div>
        </div>

        <div class="divider"></div>

        <div class="info-grid">
            <div class="info-item">
                <div class="info-item-label">Admin ID</div>
                <div class="info-item-value">#<?php echo $user['id']; ?></div>
            </div>
            <div class="info-item">
                <div class="info-item-label">Account Type</div>
                <div class="info-item-value"><?php echo ucfirst($user['role']); ?></div>
            </div>
            <div class="info-item">
                <div class="info-item-label">Member Since</div>
                <div class="info-item-value"><?php echo isset($user['created_at']) ? date('M d, Y', strtotime($user['created_at'])) : 'N/A'; ?></div>
            </div>
            <div class="info-item">
                <div class="info-item-label">Joined On</div>
                <div class="info-item-value"><?php echo isset($user['created_at']) ? date('h:i A', strtotime($user['created_at'])) : 'N/A'; ?></div>
            </div>
        </div>
    </div>

    <div class="profile-card">
        <h4>📝 Update Profile Information</h4>
        
        <form method="POST">
            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label">Current Password</label>
                <input type="password" class="form-control" name="current_password" placeholder="Enter your current password" required>
                <small class="text-muted">Required to confirm changes</small>
            </div>

            <button type="submit" name="update_profile" class="btn btn-primary">Save Changes</button>
        </form>
    </div>

    <div class="profile-card">
        <h4>🔐 Change Password</h4>
        
        <form method="POST">
            <div class="form-group">
                <label class="form-label">Current Password</label>
                <input type="password" class="form-control" name="current_password_pwd" required>
            </div>

            <div class="form-group">
                <label class="form-label">New Password</label>
                <input type="password" class="form-control" name="new_password" placeholder="At least 6 characters" required>
            </div>

            <div class="form-group">
                <label class="form-label">Confirm New Password</label>
                <input type="password" class="form-control" name="confirm_password" required>
            </div>

            <button type="submit" name="change_password" class="btn btn-primary">Change Password</button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
