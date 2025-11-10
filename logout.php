
<?php
// Start session and log out the user by removing their session data
session_start();
unset($_SESSION['student']); // Remove student info from session
// Redirect to login page after logout
header('Location: login.php');
exit;
?>
