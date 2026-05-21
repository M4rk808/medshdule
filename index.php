<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedScheduling - Medical Appointment Scheduler System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
            color: #1a1a1a;
            background: #ffffff;
        }

        /* Navigation */
        .navbar-custom {
            background: white;
            padding: 20px 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-custom .navbar-brand {
            font-size: 20px;
            font-weight: 700;
            color: #1a1a1a;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar-custom .navbar-brand::before {
            content: '⚕️';
            font-size: 24px;
        }

        .navbar-custom .nav-link {
            color: #6b7280 !important;
            font-weight: 500;
            margin: 0 12px;
            font-size: 14px;
        }

        .navbar-custom .nav-link:hover {
            color: #1a1a1a !important;
        }

        .btn-signin, .btn-signup {
            font-size: 14px;
            font-weight: 600;
            padding: 8px 20px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .btn-signin {
            color: #6b7280;
            border: 1px solid #e5e7eb;
            background: white;
            margin: 0 8px;
        }

        .btn-signin:hover {
            color: #1a1a1a;
            border-color: #1a1a1a;
        }

        .btn-signup {
            background: #2c3e50;
            color: white;
            margin: 0 8px;
        }

        .btn-signup:hover {
            background: #1a1f2e;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(44, 62, 80, 0.2);
        }

        .hero {
            padding: 50px 0;
            background: white;
        }

        .hero-left {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .hero-image {
            width: 100%;
            max-width: 900px; 
            height: 450px;  
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            object-fit: cover; 
        }
        
        .hero-tag {
            display: inline-block;
            background: #fef3c7;
            color: #b45309;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            width: fit-content;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .hero h1 {
            font-size: 48px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 20px;
            color: #1a1a1a;
        }

        .hero p {
            font-size: 17px;
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .hero-stats {
            display: flex;
            gap: 40px;
            margin-bottom: 30px;
        }

        .stat {
            display: flex;
            flex-direction: column;
        }

        .stat-number {
            font-size: 24px;
            font-weight: 700;
            color: #1a1a1a;
        }

        .stat-label {
            font-size: 13px;
            color: #9ca3af;
            margin-top: 4px;
        }

        .hero-buttons {
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .btn-primary-large {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 12px 32px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .btn-primary-large:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(44, 62, 80, 0.3);
            color: white;
        }

        .btn-learn {
            color: #2c3e50;
            background: transparent;
            padding: 12px 24px;
            border: none;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-learn:hover {
            color: #34495e;
        }

        .hero-right {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-image {
            width: 100%;
            max-width: 400px;
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            object-fit: cover;
        }

        /* Why Choose Section */
        .why-choose {
            padding: 100px 0;
            background: #f9fafb;
        }

        .why-choose-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .why-choose-header h2 {
            font-size: 36px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 12px;
        }

        .why-choose-header p {
            font-size: 16px;
            color: #6b7280;
        }

        .feature-card {
            background: white;
            padding: 32px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: all 0.3s ease;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
        }

        .feature-icon {
            font-size: 40px;
            margin-bottom: 16px;
        }

        .feature-card h3 {
            font-size: 18px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 12px;
        }

        .feature-card p {
            font-size: 14px;
            color: #6b7280;
            line-height: 1.6;
        }

        /* How It Works */
        .how-it-works {
            padding: 100px 0;
            background: white;
        }

        .how-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .how-header h2 {
            font-size: 36px;
            font-weight: 700;
            color: #1c1b1b;
            margin-bottom: 12px;
        }

        .how-header p {
            font-size: 16px;
            color: #6b7280;
        }

        .step-card {
            text-align: center;
            position: relative;
        }

        .step-number {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 700;
            margin: 0 auto 20px;
        }

        .step-card h3 {
            font-size: 18px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 12px;
        }

        .step-card p {
            font-size: 14px;
            color: #6b7280;
            line-height: 1.6;
        }

        /* CTA Section */
        .cta-section {
            padding: 80px 0;
            text-align: center;
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
        }

        .cta-section h2 {
            font-size: 40px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .cta-section p {
            font-size: 17px;
            opacity: 0.95;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .btn-cta {
            background: white;
            color: #2c3e50;
            padding: 12px 32px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .btn-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
            color: #2c3e50;
        }

        /* Footer */
        footer {
            background: #111827;
            color: #9ca3af;
            padding: 40px 0;
            text-align: center;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 32px;
            }

            .hero-stats {
                gap: 20px;
                margin-bottom: 20px;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .why-choose-header h2,
            .how-header h2,
            .cta-section h2 {
                font-size: 28px;
            }

            .navbar-custom .nav-link {
                margin: 0 8px;
            }
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="index.php">MedScheduling</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto">
                    <?php if(isset($_SESSION['user'])): ?>
                        <?php if($_SESSION['user']['role'] == 'admin'): ?>
                            <a class="nav-link" href="admin/dashboard.php">Dashboard</a>
                            <a class="nav-link" href="auth/logout.php">Logout</a>
                        <?php else: ?>
                            <a class="nav-link" href="patient/dashboard.php">Dashboard</a>
                            <a class="nav-link" href="auth/logout.php">Logout</a>
                        <?php endif; ?>
                    <?php else: ?>
                        <a class="btn-signin" href="auth/login.php">Sign In</a>
                        <a class="btn-signup" href="auth/register.php">Get Started</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center gy-4">
                <div class="col-lg-6 hero-left">
                    <span class="hero-tag">Modern Healthcare Scheduling</span>
                    <h1>Book Your Medical Appointments Effortlessly</h1>
                    <p>Connect with experienced healthcare professionals in seconds. Schedule appointments at your convenience and manage your health journey with ease.</p>
                    
                    <div class="hero-stats">
                        <div class="stat">
                            <div class="stat-number">500+</div>
                            <div class="stat-label">Doctors</div>
                        </div>
                        <div class="stat">
                            <div class="stat-number">10k+</div>
                            <div class="stat-label">Happy Patients</div>
                        </div>
                        <div class="stat">
                            <div class="stat-number">24/7</div>
                            <div class="stat-label">Support</div>
                        </div>
                    </div>
                    
                    <div class="hero-buttons">
                        <?php if(!isset($_SESSION['user'])): ?>
                            <a href="auth/register.php" class="btn-primary-large">Get Started</a>
                            <a href="auth/login.php" class="btn-learn">Learn More →</a>
                        <?php else: ?>
                            <?php if($_SESSION['user']['role'] == 'admin'): ?>
                                <a href="admin/dashboard.php" class="btn-primary-large">Admin Panel</a>
                            <?php else: ?>
                                <a href="patient/dashboard.php" class="btn-primary-large">My Dashboard</a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-6 hero-right">
                    <img src="https://img.freepik.com/premium-photo/group-doctors-are-standing-hospital-corridor_1158271-723.jpg?w=2000" alt="Doctor" class="hero-image">
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Section -->
    <section class="why-choose">
        <div class="container">
            <div class="why-choose-header">
                <h2>Why Choose MedScheduling?</h2>
                <p>Experience seamless healthcare scheduling with our modern platform designed for both patients and doctors.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">📅</div>
                        <h3>Easy Scheduling</h3>
                        <p>Book appointments in seconds with our intuitive calendar interface. Choose your preferred date and time slot.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">👨‍⚕️</div>
                        <h3>Expert Doctors</h3>
                        <p>Access a network of qualified healthcare professionals across various specializations.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">🔒</div>
                        <h3>Secure & Private</h3>
                        <p>Your health information is protected with enterprise-grade security and privacy measures.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="how-it-works">
        <div class="container">
            <div class="how-header">
                <h2>How It Works</h2>
                <p>Getting started is simple and quick</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <h3>Create Account</h3>
                        <p>Sign up as a patient or doctor in less than a minute</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <h3>Find a Doctor</h3>
                        <p>Browse through our network of qualified professionals</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <h3>Book & Visit</h3>
                        <p>Select a time and confirm your appointment instantly</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2>Ready to Transform Your Healthcare Experience?</h2>
            <p>Join thousands of patients and doctors who trust MedScheduling for their healthcare scheduling needs.</p>
            <?php if(!isset($_SESSION['user'])): ?>
                <a href="auth/register.php" class="btn-cta">Get Started Today →</a>
            <?php else: ?>
                <?php if($_SESSION['user']['role'] == 'admin'): ?>
                    <a href="admin/dashboard.php" class="btn-cta">Go to Admin Panel →</a>
                <?php else: ?>
                    <a href="patient/dashboard.php" class="btn-cta">Go to Dashboard →</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2026 MedScheduling. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>