<?php
session_start();    // Remove all session variables
session_destroy();   // Destroy the session
header("Location:login.html");  // Redirect to login page after logout
exit();
?>