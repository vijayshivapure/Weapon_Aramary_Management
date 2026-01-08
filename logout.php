<?php
session_start();
session_unset();
session_destroy();

// Set success message for login page
session_start();
$_SESSION['message'] = "Logout successful!";

header("Location: login.php");
exit;
