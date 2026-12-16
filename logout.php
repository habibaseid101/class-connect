
<?php

session_start();

// Remove all session information
$_SESSION = array();

// Destroy the administrator session
session_destroy();

// Return to the login page
header("Location: login.php");
exit();

?>
