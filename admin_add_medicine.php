<?php
session_start();

// 1. Check if logged in at all
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin.php');
    exit;
}

// 2. CHECK PERMISSIONS
// Allow access if: User is Admin OR User has 'perm_medicines' set to 1
if ($_SESSION['role'] !== 'admin' && ($_SESSION['perm_medicines'] ?? 0) != 1) {
    // Styling for the Access Denied message
    echo '<div style="text-align: center; margin-top: 50px; font-family: Arial, sans-serif;">';
    echo '<h1 style="color: #dc3545;">⛔ Access Denied</h1>';
    echo '<p>You do not have permission to add medicines.</p>';
    echo '<a href="admin_dashboard.php" style="color: #017E45; font-weight: bold;">Return to Dashboard</a>';
    echo '</div>';
    exit;
}

require_once '../backend/medicines.php';
$message = '';
$message_type = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $good_for_text = $_POST['good_for_text'] ?? '';
    $price_range = $_POST['price_range'] ?? '';
    $brand_names = $_POST['brand_names'] ?? '';
    if (!empty($name) && !empty($good_for_text)) {
        $stmt = $conn->prepare("INSERT INTO medicines (name, good_for_text, price_range, brand_names, back_page_link, back_page_text) VALUES (?, ?, ?, ?, ?, ?)");
        $back_page_link = 'Medicine.html';
        $back_page_text = 'Back to Medicines';
        $stmt->bind_param("ssssss", $name, $good_for_text, $price_range, $brand_names, $back_page_link, $back_page_text);
        if ($stmt->execute()) {
            $message = 'Medicine added successfully!';
            $message_type = 'success';
            $_POST = [];
        } else {
            $message = 'Error: ' . $stmt->error;
            $message_type = 'error';
        }
        $stmt->close();
    } else {
        $message = 'Please fill required fields';
        $message_type = 'error';
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Medicine - Admin</title>
    <link rel="icon" type="image/png" href="../PHOTOS/B4.png">
    <link rel="stylesheet" href="../CSS/admin_add_medicine.css">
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
            <h1>Add New Medicine</h1>
            <?php if ($message): ?>
                <div class="message <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Medicine Name *</label>
                    <input type="text" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Good For *</label>
                    <textarea name="good_for_text" required><?php echo htmlspecialchars($_POST['good_for_text'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Price Range</label>
                    <input type="text" name="price_range" value="<?php echo htmlspecialchars($_POST['price_range'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Brand Names</label>
                    <textarea name="brand_names"><?php echo htmlspecialchars($_POST['brand_names'] ?? ''); ?></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="submit-btn">➕ Add Medicine</button>
                    <a href="admin_medicines.php" class="cancel-btn">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>