<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

// Check if admin is logged in AND has admin role
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true || $_SESSION['role'] !== 'admin') {
    header('Location: admin.php');
    exit;
}

require_once '../backend/medicines.php';

$message = '';
$message_type = '';

// --- 1. HANDLE ADDING NEW USER ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_user') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'pharmacist';
    
    // Capture permission checkboxes (1 if checked, 0 if not)
    $perm_meds = isset($_POST['perm_medicines']) ? 1 : 0;
    $perm_symp = isset($_POST['perm_symptoms']) ? 1 : 0;
    
    // If user is Admin, force permissions to 1
    if ($role === 'admin') {
        $perm_meds = 1;
        $perm_symp = 1;
    }

    if (empty($username) || empty($password)) {
        $message = 'Username and password are required';
        $message_type = 'error';
    } else if (strlen($password) < 6) {
        $message = 'Password must be at least 6 characters';
        $message_type = 'error';
    } else if (!in_array($role, ['admin', 'pharmacist'])) {
        $message = 'Invalid role selected';
        $message_type = 'error';
    } else {
        $password_hash = password_hash($password, PASSWORD_BCRYPT);
        
        // Updated INSERT to include permissions
        $stmt = $conn->prepare("INSERT INTO admin_users (username, password_hash, role, perm_medicines, perm_symptoms) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssii", $username, $password_hash, $role, $perm_meds, $perm_symp);
        
        if ($stmt->execute()) {
            $message = 'User added successfully!';
            $message_type = 'success';
        } else {
            if (strpos($stmt->error, 'Duplicate entry') !== false) {
                $message = 'Username already exists';
            } else {
                $message = 'Error adding user: ' . $stmt->error;
            }
            $message_type = 'error';
        }
        $stmt->close();
    }
}

// --- 2. HANDLE UPDATING ROLE ---
if (isset($_GET['update_role'])) {
    $user_id = intval($_GET['user_id']);
    $new_role = $_GET['new_role'];
    
    if (in_array($new_role, ['admin', 'pharmacist'])) {
        // If changing to Admin, grant all permissions. If Pharma, reset to 0 (or keep existing - here we reset for safety)
        $perm_val = ($new_role === 'admin') ? 1 : 0;

        $stmt = $conn->prepare("UPDATE admin_users SET role = ?, perm_medicines = ?, perm_symptoms = ? WHERE id = ?");
        $stmt->bind_param("siii", $new_role, $perm_val, $perm_val, $user_id);
        
        if ($stmt->execute()) {
            $message = 'User role updated!';
            $message_type = 'success';
        }
        $stmt->close();
    }
}

// --- 3. HANDLE TOGGLING PERMISSIONS (NEW FEATURE) ---
if (isset($_GET['toggle_perm'])) {
    $user_id = intval($_GET['user_id']);
    $perm_type = $_GET['toggle_perm']; // 'meds' or 'symp'
    $new_val = intval($_GET['val']); // 1 or 0
    
    $col_name = '';
    if ($perm_type === 'meds') $col_name = 'perm_medicines';
    if ($perm_type === 'symp') $col_name = 'perm_symptoms';
    
    if ($col_name) {
        $stmt = $conn->prepare("UPDATE admin_users SET $col_name = ? WHERE id = ?");
        $stmt->bind_param("ii", $new_val, $user_id);
        if ($stmt->execute()) {
            $message = 'Permission updated successfully!';
            $message_type = 'success';
        }
        $stmt->close();
    }
}

// --- 4. HANDLE DELETING USER ---
if (isset($_GET['delete'])) {
    $user_id = intval($_GET['delete']);
    if ($user_id == ($_SESSION['admin_id'] ?? 0)) {
        $message = 'You cannot delete your own account';
        $message_type = 'error';
    } else {
        $stmt = $conn->prepare("DELETE FROM admin_users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        if ($stmt->execute()) {
            $message = 'User deleted successfully!';
            $message_type = 'success';
        }
        $stmt->close();
    }
}

// --- 5. GET ALL USERS (Updated SELECT) ---
$stmt = $conn->prepare("SELECT id, username, role, created_at, last_login, perm_medicines, perm_symptoms FROM admin_users ORDER BY created_at DESC");  
$stmt->execute();
$result = $stmt->get_result();
$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin</title>
    <link rel="icon" type="image/png" href="../PHOTOS/B4.png">
    <link rel="stylesheet" href="../CSS/admin_manage_users.css">
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <h1>🏥 BotiGuide Admin</h1>
            <a href="admin_logout.php" class="logout-btn">Logout</a>
        </div>
    </header>
    
    <div class="container">
        <div class="back-link">
            <a href="admin_dashboard.php">← Back to Dashboard</a>
        </div>
        
        <div class="page-header">
            <h1>Manage Users & Permissions</h1>
        </div>
        
        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <div class="form-container">
            <h2>Add New User</h2>
            <form method="POST" action="">
                <input type="hidden" name="action" value="add_user">
                <div class="form-row">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required minlength="6">
                    </div>
                    
                    <div class="form-group">
                        <label for="role">Role</label>
                        <select id="role" name="role" required>
                            <option value="pharmacist">Pharmacist</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Initial Permissions</label>
                        <div style="margin-top: 5px;">
                            <label style="margin-right: 15px;">
                                <input type="checkbox" name="perm_medicines" value="1"> Medicines
                            </label>
                            <label>
                                <input type="checkbox" name="perm_symptoms" value="1"> Symptoms
                            </label>
                        </div>
                        <small style="color:#666; margin-top:5px;">(Admins automatically get all)</small>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="submit-btn">➕ Add User</button>
                </div>
            </form>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th width="5%">ID</th>
                    <th width="15%">Username</th>
                    <th width="15%">Role</th>
                    <th width="20%">Permissions (Revoke/Grant)</th> <th width="15%">Created</th>
                    <th width="15%">Last Login</th>
                    <th width="10%">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $user): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td>
                        <select class="role-select" onchange="location.href='?update_role=true&user_id=<?php echo $user['id']; ?>&new_role='+this.value;">
                            <option value="pharmacist" <?php echo ($user['role'] === 'pharmacist') ? 'selected' : ''; ?>>Pharmacist</option>
                            <option value="admin" <?php echo ($user['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
                        </select>
                    </td>

                    <td>
                        <?php 
                        $isAdmin = ($user['role'] === 'admin');
                        $isSelf = ($user['id'] == ($_SESSION['admin_id'] ?? 0));
                        
                        // If user is Admin, checkboxes are checked but disabled (visual only)
                        // If user is Pharmacist, checkboxes are clickable and toggle via URL
                        ?>
                        
                        <label class="perm-toggle <?php echo $isAdmin ? 'disabled-perm' : ''; ?>" title="Can add/edit medicines">
                            <input type="checkbox" 
                                <?php echo ($user['perm_medicines'] == 1 || $isAdmin) ? 'checked' : ''; ?>
                                <?php if(!$isAdmin): ?>
                                    onclick="location.href='?toggle_perm=meds&user_id=<?php echo $user['id']; ?>&val=' + (this.checked ? 1 : 0)"
                                <?php else: ?>
                                    disabled
                                <?php endif; ?>
                            > 
                            Medicines
                        </label>

                        <label class="perm-toggle <?php echo $isAdmin ? 'disabled-perm' : ''; ?>" title="Can add/edit symptoms">
                            <input type="checkbox" 
                                <?php echo ($user['perm_symptoms'] == 1 || $isAdmin) ? 'checked' : ''; ?>
                                <?php if(!$isAdmin): ?>
                                    onclick="location.href='?toggle_perm=symp&user_id=<?php echo $user['id']; ?>&val=' + (this.checked ? 1 : 0)"
                                <?php else: ?>
                                    disabled
                                <?php endif; ?>
                            > 
                            Symptoms
                        </label>
                    </td>

                    <td>
                        <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                        <div style="font-size: 11px; color: #888;"><?php echo date('h:i A', strtotime($user['created_at'])); ?></div>
                    </td>

                    <td>
                        <?php if($user['last_login']): ?>
                            <?php echo date('M d, Y', strtotime($user['last_login'])); ?>
                            <div style="font-size: 11px; color: #888;"><?php echo date('h:i A', strtotime($user['last_login'])); ?></div>
                        <?php else: ?>
                            <span style="color: #999; font-style: italic;">Never</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <div class="actions">
                            <?php if (!$isSelf): ?>
                                <a href="?delete=<?php echo $user['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                            <?php else: ?>
                                <span style="color: #999; font-size: 12px;">Current User</span>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>