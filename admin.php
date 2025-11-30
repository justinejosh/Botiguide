<?php
session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: admin_dashboard.php');
    exit;
}

$error = '';
$max_attempts = 5;
$lockout_time = 15 * 60; // 15 minutes

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Get client IP for rate limiting
    $client_ip = $_SERVER['REMOTE_ADDR'];
    
    // Check if IP is locked out
    if (isset($_SESSION['login_attempts'][$client_ip])) {
        $last_attempt = $_SESSION['login_attempts'][$client_ip]['time'];
        $attempts = $_SESSION['login_attempts'][$client_ip]['count'];
        
        if ($attempts >= $max_attempts && (time() - $last_attempt) < $lockout_time) {
            $error = 'Too many login attempts. Please try again later.';
        } else if ((time() - $last_attempt) >= $lockout_time) {
            // Reset attempts after lockout period
            unset($_SESSION['login_attempts'][$client_ip]);
        }
    }
    
    if (!$error && !empty($username) && !empty($password)) {
        // SECURITY: Change these credentials immediately!
        // In production, store hashed passwords in the database
        $valid_username = 'admin';
        $valid_password_hash = password_hash('admin123', PASSWORD_BCRYPT);
        
        // For secure setup, you should load from database:
        // require_once 'backend/symptoms.php';
        // $stmt = $conn->prepare("SELECT password_hash FROM admin_users WHERE username = ?");
        // $stmt->bind_param("s", $username);
        // $stmt->execute();
        // $result = $stmt->get_result();
        // if ($result->num_rows > 0) {
        //     $row = $result->fetch_assoc();
        //     if (password_verify($password, $row['password_hash'])) {
        //         // Login successful
        //     }
        // }
        
        // For now, using hardcoded hashed password (replace with database in production)
        if ($username === $valid_username && password_verify($password, $valid_password_hash)) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $username;
            $_SESSION['login_time'] = time();
            $_SESSION['session_token'] = bin2hex(random_bytes(32));
            
            // Clear login attempts
            unset($_SESSION['login_attempts'][$client_ip]);
            
            // Set secure session cookie
            ini_set('session.cookie_httponly', 1);
            ini_set('session.cookie_secure', 1); // Enable for HTTPS
            ini_set('session.cookie_samesite', 'Strict');
            
            header('Location: admin_dashboard.php');
            exit;
        } else {
            $error = 'Invalid username or password';
            
            // Track login attempts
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
    } else if (!$error) {
        $error = 'Please enter both username and password';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - BotiGuide</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #017E45 0%, #20d87f 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .login-header h1 {
            color: #017E45;
            margin-bottom: 5px;
            font-size: 28px;
        }
        
        .login-header p {
            color: #666;
            font-size: 14px;
        }
        
        .security-notice {
            background: #fff3cd;
            color: #856404;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #ffc107;
            font-size: 12px;
        }
        
        .error-message {
            background: #ffebee;
            color: #c62828;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #c62828;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #017E45;
            box-shadow: 0 0 5px rgba(1, 126, 69, 0.3);
        }
        
        .login-btn {
            width: 100%;
            padding: 12px;
            background: #017E45;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 10px;
        }
        
        .login-btn:hover {
            background: #20d87f;
        }
        
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .back-link a {
            color: #017E45;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s;
        }
        
        .back-link a:hover {
            color: #20d87f;
        }
    </style>
    <link rel="icon" type="image/png" href="B4.png">
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>🏥 BotiGuide Admin</h1>
            <p>Pharmacist Dashboard Login</p>
        </div>
        
        <div class="security-notice">
            <strong>⚠️ Security Notice:</strong> Please change the default credentials immediately after login. Go to Settings to update your password.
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