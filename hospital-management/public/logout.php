<?php
session_start();           // Start the session (if not already started)
session_unset();           // Unset all session variables
session_destroy();         // Destroy the session
header("Location: /hospital-management/public/index.php"); // Redirect to home/login
exit;
