<?php
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli('localhost', 'root', 'medical_scheduler');

if ($conn->connect_error) {
    echo 'CONNECT ERROR: ' . $conn->connect_error;
    exit(1);
}

$result = $conn->query('SHOW TABLES');
if (!$result) {
    echo 'SHOW TABLES ERROR: ' . $conn->error;
    exit(1);
}

var_dump($result);
?>  
