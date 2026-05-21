<?php
// Test basic MySQL connection without database
$conn = new mysqli("localhost","root","");

if($conn->connect_error){
    echo "Basic connection failed: " . $conn->connect_error . "\n";
    echo "Error code: " . $conn->connect_errno . "\n";
} else {
    echo "Basic connection successful!\n";

    // Try to select the database
    if($conn->select_db("medical_scheduler")) {
        echo "Database selection successful!\n";
    } else {
        echo "Database selection failed: " . $conn->error . "\n";
    }

    $conn->close();
}
?>