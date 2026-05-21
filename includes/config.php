<?php
$conn = new mysqli('localhost', 'root', '', 'medical_scheduler');

if($conn->connect_error){
    die("Database connection failed: " . $conn->connect_error);
}

session_start();
?>