<?php
include '../includes/config.php';

$message = '';

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validate input
    if(empty($email) || empty($password)) {
        $message = '<div class="alert alert-danger">Please fill in all fields.</div>';
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = '<div class="alert alert-danger">Please enter a valid email address.</div>';
    } else {
        // Use prepared statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        if(!$stmt) {
            $message = '<div class="alert alert-danger">Database error: ' . htmlspecialchars($conn->error) . '</div>';
        } else {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();

            if($user && password_verify($password, $user['password'])){
                $_SESSION['user'] = $user;

                if($user['role'] == "admin"){
                    header("Location: ../admin/dashboard.php");
                } elseif($user['role'] == "doctor"){
                    header("Location: ../doctor/dashboard.php");
                } else {
                    header("Location: ../patient/dashboard.php");
                }
                exit();
            } else {
                $message = '<div class="alert alert-danger">Invalid email or password.</div>';
            }
        }
    }
}


?>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    background: #f5f5f5;
}

.auth-container {
    display: flex;
    height: 100vh;
    background: #f5f5f5;
}

.auth-left {
    width: 60%;
    background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
    color: white;
    padding: 5px 30px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.auth-left h1 {
    font-size: 45px;
    font-weight: 700;
    line-height: 1.2;
    margin: 40px 0 20px 0;
}

.auth-left p {
    font-size: 16px;
    opacity: 0.9;
    margin-bottom: 40px;
    line-height: 1.6;
}
.hero {
    padding: 100px 0;
    background: white;
}

.hero-left {
    display: flex;
    flex-direction: column;
    justify-content:center;
}

.hero-image {
    width: 100%;
    max-width: 900px; /* Increased from 400px to make it "big" */
    height: 300px;    /* Sets a consistent large height */
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    object-fit: cover; /* Ensures the image doesn't stretch/distort */
}

.auth-features {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin: 40px 0;
}

.auth-feature {
    display: flex;
    gap: 15px;
    align-items: flex-start;
}

.auth-feature-icon {
    font-size: 28px;
    min-width: 40px;
}

.auth-feature-text {
    font-size: 15px;
    opacity: 0.95;
}

.auth-right {
    width: 50%;
    background: white;
    padding: 60px 50px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    overflow-y: auto;
}

.auth-header {
    margin-bottom: 30px;
}

.auth-header h2 {
    font-size: 32px;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 8px;
}

.auth-header p {
    font-size: 15px;
    color: #9ca3af;
}

.form-group {
    margin-bottom: 24px;
}

.form-group label {
    display: block;
    font-size: 14px;
    font-weight: 500;
    color: #1a1a1a;
    margin-bottom: 8px;
}

.input-wrapper {
    position: relative;
}

.form-control {
    width: 100%;
    padding: 12px 14px 12px 40px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    font-size: 14px;
    background-color: #f3f4f6;
    transition: all 0.3s ease;
    font-family: inherit;
}

.form-control:focus {
    outline: none;
    background-color: #ffffff;
    border-color: #2c3e50;
    box-shadow: 0 0 0 3px rgba(44, 62, 80, 0.1);
}

.form-control::placeholder {
    color: #9ca3af;
}

.form-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 18px;
    color: #6b7280;
}

.btn-submit {
    width: 100%;
    padding: 12px 24px;
    background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    margin-top: 20px;
    transition: all 0.3s ease;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(44, 62, 80, 0.2);
}

.alert {
    padding: 14px 16px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
}

.alert-danger {
    background-color: #fee2e2;
    color: #991b1b;
    border: 1px solid #fecaca;
}

.alert-success {
    background-color: #dcfce7;
    color: #166534;
    border: 1px solid #bbf7d0;
}

.auth-footer {
    margin-top: 24px;
    text-align: center;
    border-top: 1px solid #e5e7eb;
    padding-top: 20px;
}

.auth-footer p {
    font-size: 14px;
    color: #6b7280;
    margin: 0;
}

.auth-footer a {
    color: #2c3e50;
    font-weight: 600;
    text-decoration: none;
}

.auth-footer a:hover {
    text-decoration: underline;
}

@media (max-width: 768px) {
    .auth-container {
        flex-direction: column;
        height: auto;
    }
    
    .auth-left,
    .auth-right {
        width: 100%;
        padding: 40px 20px;
    }
    
    .auth-left {
        min-height: auto;
        padding: 40px 20px 60px;
    }
    
    .auth-left h1 {
        font-size: 28px;
    }
}
</style>

<div class="auth-container">
    <!-- Left Side: Marketing Content -->
    <div class="auth-left">
    <div>
        <h1>Start Your Healthcare Journey</h1>
        <p>Join our platform to schedule appointments with qualified doctors at your convenience.</p>
        
        <div class="auth-features">
            <div class="auth-feature">
                <div class="auth-feature-icon">📋</div>
                <div class="auth-feature-text">Easy appointment scheduling</div>
            </div>
            <div class="auth-feature">
                <div class="auth-feature-icon">👨‍⚕️</div>
                <div class="auth-feature-text">Access to qualified professionals</div>
            </div>
        </div>
    </div>

    <img src="https://img.freepik.com/premium-photo/group-doctors-are-standing-hospital-corridor_1158271-723.jpg?w=2000" alt="Doctor" class="hero-image">
    
    <div style="opacity: 0.9; font-size: 13px; margin-top: 20px;">
        &copy; 2026 MedScheduling. All rights reserved.
    </div>
</div>
    
    <!-- Right Side: Login Form -->
    <div class="auth-right">
        <div class="auth-header">
            <h2>Sign in</h2>
            <p>Sign in to your account</p>
        </div>
        
        <?php if($message) echo $message; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-wrapper">
                    <span class="form-icon">✉️</span>
                    <input type="email" name="email" id="email" class="form-control" placeholder="your@example.com" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <span class="form-icon">🔒</span>
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                </div>
            </div>
            
            <button type="submit" name="login" class="btn-submit">Sign In</button>
        </form>
        
        <div class="auth-footer">
            <p>Don't have an account? <a href="register.php">Create Account</a></p>
            <p style="margin-top: 8px;"><a href="../index.php">← Back to Home</a></p>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>