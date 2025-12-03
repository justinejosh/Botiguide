<?php
// 1. Enable Error Reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// 2. Check Login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin.php');
    exit;
}

// 3. CHECK PERMISSIONS (This is the critical fix)
// Allow if Admin OR if the user has the 'perm_medicines' flag set to 1
if ($_SESSION['role'] !== 'admin' && ($_SESSION['perm_medicines'] ?? 0) != 1) {
    echo '<div style="text-align: center; margin-top: 50px;">';
    echo '<h1 style="color: #dc3545;">⛔ Access Denied</h1>';
    echo '<p>You do not have permission to edit medicines.</p>';
    echo '<a href="admin_dashboard.php">Return to Dashboard</a>';
    echo '</div>';
    exit;
}

require_once '../backend/medicines.php';

$message = '';
$message_type = '';
$id = $_GET['id'] ?? 0;

if (!$id) {
    header('Location: admin_medicines.php');
    exit;
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $good_for_text = $_POST['good_for_text'] ?? '';
    $price_range = $_POST['price_range'] ?? '';
    $brand_names = $_POST['brand_names'] ?? '';
    
    if (!empty($name) && !empty($good_for_text)) {
        // Regenerate slug in case name changed
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

        $stmt = $conn->prepare("UPDATE medicines SET name=?, slug=?, good_for_text=?, price_range=?, brand_names=? WHERE id=?");
        $stmt->bind_param("sssssi", $name, $slug, $good_for_text, $price_range, $brand_names, $id);
        
        if ($stmt->execute()) {
            $message = 'Medicine updated successfully!';
            $message_type = 'success';
        } else {
            $message = 'Error updating: ' . $stmt->error;
            $message_type = 'error';
        }
        $stmt->close();
    } else {
        $message = 'Please fill required fields';
        $message_type = 'error';
    }
}

// Fetch Current Data
$stmt = $conn->prepare("SELECT * FROM medicines WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$medicine = $result->fetch_assoc();

if (!$medicine) {
    die("Medicine not found");
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Medicine - Admin</title>
    <link rel="stylesheet" href="../CSS/admin_add_medicine.css"> 
    <link rel="icon" type="image/png" href="../PHOTOS/B4.png">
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
            <a href="admin_medicines.php">← Back to Medicines</a>
        </div>
        
        <div class="form-container">
            <h1>Edit Medicine</h1>
            
            <?php if ($message): ?>
                <div class="message <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" onsubmit="return confirm('Are you sure you want to update this medicine?');">
                <div class="form-group">
                    <label>Medicine Name *</label>
                    <input type="text" name="name" required value="<?php echo htmlspecialchars($medicine['name']); ?>">
                </div>
                
                <div class="form-group">
                    <label>Good For *</label>
                    <textarea name="good_for_text" required><?php echo htmlspecialchars($medicine['good_for_text']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Price Range</label>
                    <input type="text" name="price_range" value="<?php echo htmlspecialchars($medicine['price_range']); ?>">
                </div>
                
                <div class="form-group">
                    <label>Brand Names</label>
                    <textarea name="brand_names"><?php echo htmlspecialchars($medicine['brand_names']); ?></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="submit-btn">💾 Update Medicine</button>
                    <a href="admin_medicines.php" class="cancel-btn">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>