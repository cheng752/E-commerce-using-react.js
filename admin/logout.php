<?php
session_start();
session_destroy();  // Destroy all session data
header("Location: login_register.php");  // Redirect to login/register page
exit();
?>
