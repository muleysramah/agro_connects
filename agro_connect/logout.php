<?php
// logout.php - Make sure this is in your agoro folder
session_start();

// Destroy all session data
session_destroy();

// Redirect to login page
header('Location: login.php');
exit();
?>