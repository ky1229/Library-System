<?php
session_start(); // Start the session so we can access the existing session data
session_unset(); // Remove all session variables (clears user data)
session_destroy(); // Destroy the session completely (logs the user out)

header("Location: login.php"); // Redirect the user to the login page after logout
exit; // Stop script execution to ensure redirect happens
?>

