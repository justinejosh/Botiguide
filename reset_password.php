<?php
// reset_password.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../backend/medicines.php'; 

// --- CHANGE THESE TWO LINES ---
$username = 'pharmacist';         // Target the pharmacist account
$new_password = 'pharma123';  // The password you want to use
// ------------------------------

$new_hash = password_hash($new_password, PASSWORD_BCRYPT);

$stmt = $conn->prepare("UPDATE admin_users SET password_hash = ? WHERE username = ?");
$stmt->bind_param("ss", $new_hash, $username);

if ($stmt->execute()) {
    echo "<h1>✅ Password Reset Successful</h1>";
    echo "<p>User: <b>$username</b></p>";
    echo "<p>New Password: <b>$new_password</b></p>";
    echo "<a href='admin.php'>Click here to Login</a>";
} else {
    echo "<h1>❌ Error</h1>";
    echo $stmt->error;
}
?>