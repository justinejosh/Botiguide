<?php
session_start();

// Destroy session
session_destroy();

// Redirect to admin login
header('Location: admin.php');
exit;
?> 