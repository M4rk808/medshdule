<?php
// destroy session and redirect to home
if(session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
session_unset();
session_destroy();

// send redirect and exit immediately to avoid further output
header("Location: ../index.php");
exit();

// fallback content if redirect fails
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Logged Out</title></head><body>
<p>You have been logged out. <a href="../index.php">Click here</a> to return home.</p>
</body></html>