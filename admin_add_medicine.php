<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// 2. Check Login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin.php');
    exit;
}

// 3. CHECK PERMISSIONS (The Fix)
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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $good_for_text = $_POST['good_for_text'] ?? '';
    $price_range = $_POST['price_range'] ?? '';
    $brand_names = $_POST['brand_names'] ?? '';
    
    if (!empty($name) && !empty($good_for_text)) {
        
        // --- NEW: Generate Slug automatically ---
        // Converts "Medicine Name 500mg" -> "medicine-name-500mg"
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

        // --- UPDATED QUERY ---
        // Added 'slug' to the columns and values
        $sql = "INSERT INTO medicines (name, slug, good_for_text, price_range, brand_names) VALUES (?, ?, ?, ?, ?)";
        
        if ($stmt = $conn->prepare($sql)) {
            // Updated bind_param: "sssss" (5 strings now)
            $stmt->bind_param("sssss", $name, $slug, $good_for_text, $price_range, $brand_names);
            
            if ($stmt->execute()) {
                $message = 'Medicine added successfully!';
                $message_type = 'success';
                $_POST = []; // Clear form
            } else {
                // If it fails (e.g., slug already exists), show error
                if (strpos($stmt->error, 'Duplicate entry') !== false) {
                     $message = 'Error: A medicine with this name/slug already exists.';
                } else {
                     $message = 'Database Error: ' . $stmt->error;
                }
                $message_type = 'error';
            }
            $stmt->close();
        } else {
            $message = 'Query Error: ' . $conn->error;
            $message_type = 'error';
        }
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
            <form method="POST" onsubmit="return confirm('Are you sure you want to add this medicine?');">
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