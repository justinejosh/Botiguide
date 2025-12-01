<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: admin_dashboard.php');
    exit;
}

require_once '../backend/medicines.php';

$error = '';
$max_attempts = 5;
$lockout_time = 15 * 60;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $client_ip = $_SERVER['REMOTE_ADDR'];
    
    // Check if IP is locked out
    if (isset($_SESSION['login_attempts'][$client_ip])) {
        $last_attempt = $_SESSION['login_attempts'][$client_ip]['time'];
        $attempts = $_SESSION['login_attempts'][$client_ip]['count'];
        
        if ($attempts >= $max_attempts && (time() - $last_attempt) < $lockout_time) {
            $error = 'Too many login attempts. Please try again later.';
        } else if ((time() - $last_attempt) >= $lockout_time) {
            unset($_SESSION['login_attempts'][$client_ip]);
        }
    }
    
    if (!$error && !empty($username) && !empty($password)) {
        // Use prepared statement to get user from database
        // Update SELECT to fetch permissions
        $stmt = $conn->prepare("SELECT id, username, password_hash, role, perm_medicines, perm_symptoms FROM admin_users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($password, $user['password_hash'])) {
                // Check if role is valid (admin or pharmacist)
                if ($user['role'] !== 'admin' && $user['role'] !== 'pharmacist') {
                    $error = 'Your account is inactive';
                } else {
                    // Standard Session Variables
                    $_SESSION['admin_logged_in'] = true;
                    $_SESSION['admin_id'] = $user['id'];
                    $_SESSION['admin_username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];

                    // --- 🔽 PASTE THIS NEW BLOCK HERE 🔽 ---
                    if ($user['role'] === 'admin') {
                        // Admins get full access automatically
                        $_SESSION['perm_medicines'] = 1;
                        $_SESSION['perm_symptoms'] = 1;
                    } else {
                        // Pharmacists get access based on database settings
                        // (Ensure your database columns 'perm_medicines' and 'perm_symptoms' exist!)
                        $_SESSION['perm_medicines'] = $user['perm_medicines'];
                        $_SESSION['perm_symptoms'] = $user['perm_symptoms'];
                    }
                    // --- 🔼 END NEW BLOCK 🔼 ---

                    $_SESSION['login_time'] = time();
                    $_SESSION['session_token'] = bin2hex(random_bytes(32));

                    unset($_SESSION['login_attempts'][$client_ip]);

                    // --- 🔽 ADD THIS CODE HERE 🔽 ---
                    $update_stmt = $conn->prepare("UPDATE admin_users SET last_login = NOW() WHERE id = ?");
                    $update_stmt->bind_param("i", $user['id']);
                    $update_stmt->execute();
                    $update_stmt->close();
                    // --- 🔼 END OF NEW CODE 🔼 ---

                    header('Location: admin_dashboard.php');
                    exit;
                }
            } else {
                $error = 'Invalid username or password';
                
                if (!isset($_SESSION['login_attempts'])) {
                    $_SESSION['login_attempts'] = array();
                }
                if (!isset($_SESSION['login_attempts'][$client_ip])) {
                    $_SESSION['login_attempts'][$client_ip] = array('count' => 1, 'time' => time());
                } else {
                    $_SESSION['login_attempts'][$client_ip]['count']++;
                    $_SESSION['login_attempts'][$client_ip]['time'] = time();
                }
            }
        } else {
            $error = 'Invalid username or password';
            
            if (!isset($_SESSION['login_attempts'])) {
                $_SESSION['login_attempts'] = array();
            }
            if (!isset($_SESSION['login_attempts'][$client_ip])) {
                $_SESSION['login_attempts'][$client_ip] = array('count' => 1, 'time' => time());
            } else {
                $_SESSION['login_attempts'][$client_ip]['count']++;
                $_SESSION['login_attempts'][$client_ip]['time'] = time();
            }
        }
        
        $stmt->close();
    } else if (!$error) {
        $error = 'Please enter both username and password';
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - BotiGuide</title>
    <link rel="icon" type="image/png" href="../PHOTOS/B4.png">
    <link rel="stylesheet" href="../CSS/admin.css">
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>🏥 BotiGuide Admin</h1>
            <p>Admin & Staff Login</p>
        </div>
        
        <?php if ($error): ?>
            <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="login-btn">Login</button>
        </form>
        
        <div class="back-link">
            <a href="index.php">← Back to BotiGuide</a>
        </div>
    </div>
</body>
</html>