<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Scheduler</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<?php if(session_status() !== PHP_SESSION_ACTIVE) session_start(); ?>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="/medical_scheduler/">📅 MedScheduling</a>
        <div class="navbar-nav ms-auto">
            <?php if(isset($_SESSION['user'])): ?>
                <?php if($_SESSION['user']['role'] === 'admin'): ?>
                    <a class="nav-link" href="/medical_scheduler/admin/dashboard.php">Admin Dashboard</a>
                    <a class="nav-link" href="/medical_scheduler/admin/profile.php">👤 Profile</a>
                <?php elseif($_SESSION['user']['role'] === 'doctor'): ?>
                    <a class="nav-link" href="/medical_scheduler/doctor/dashboard.php">Doctor Dashboard</a>
                    <a class="nav-link" href="/medical_scheduler/doctor/appointments.php">My Appointments</a>
                    <a class="nav-link" href="/medical_scheduler/doctor/profile.php">👤 Profile</a>
                <?php else: ?>
                    <a class="nav-link" href="/medical_scheduler/patient/dashboard.php">My Dashboard</a>
                    <a class="nav-link" href="/medical_scheduler/patient/profile.php">👤 Profile</a>
                <?php endif; ?>
                <a class="nav-link" href="/medical_scheduler/auth/logout.php">Logout</a>
            <?php else: ?>
            <?php endif; ?>
        </div>
    </div>
</nav>
<div class="container mt-4">
<hr>