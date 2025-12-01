<?php
session_start();

// 1. Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin.php');
    exit;
}

// 2. NEW SECURITY CHECK: If they are a Pharmacist, KICK THEM OUT
if ($_SESSION['role'] !== 'admin') {
    // Redirect them back to the dashboard or show an error
    echo "Access Denied: You do not have permission to perform this action.";
    echo "<br><a href='admin_dashboard.php'>Return to Dashboard</a>";
    exit;
}

require_once '../backend/medicines.php';

$message = '';
$message_type = '';
$medicine = null;

if (!isset($_GET['id'])) {
    header('Location: admin_medicines.php');
    exit;
}

$id = intval($_GET['id']);

// Get medicine data
$result = $conn->query("SELECT * FROM medicines WHERE id = $id");
if ($result && $result->num_rows > 0) {
    $medicine = $result->fetch_assoc();
} else {
    header('Location: admin_medicines.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $good_for_text = $_POST['good_for_text'] ?? '';
    $price_range = $_POST['price_range'] ?? '';
    $brand_names = $_POST['brand_names'] ?? '';
    $back_page_link = $_POST['back_page_link'] ?? 'Medicine.html';
    $back_page_text = $_POST['back_page_text'] ?? 'Back to Medicines';
    
    if (empty($name) || empty($good_for_text)) {
        $message = 'Please fill in all required fields';
        $message_type = 'error';
    } else {
        $name = $conn->real_escape_string($name);
        $good_for_text = $conn->real_escape_string($good_for_text);
        $price_range = $conn->real_escape_string($price_range);
        $brand_names = $conn->real_escape_string($brand_names);
        $back_page_link = $conn->real_escape_string($back_page_link);
        $back_page_text = $conn->real_escape_string($back_page_text);
        
        $sql = "UPDATE medicines SET 
                name = '$name', 
                good_for_text = '$good_for_text', 
                price_range = '$price_range', 
                brand_names = '$brand_names',
                back_page_link = '$back_page_link',
                back_page_text = '$back_page_text'
                WHERE id = $id";
        
        if ($conn->query($sql)) {
            $message = 'Medicine updated successfully!';
            $message_type = 'success';
            // Refresh medicine data
            $result = $conn->query("SELECT * FROM medicines WHERE id = $id");
            $medicine = $result->fetch_assoc();
        } else {
            $message = 'Error updating medicine: ' . $conn->error;
            $message_type = 'error';
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Medicine - Admin</title>
    <link rel="icon" type="image/png" href="../PHOTOS/B4.png">
    <link rel="stylesheet" href="../CSS/admin_edit_medicine.css">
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
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="name">Medicine Name <span class="required">*</span></label>
                    <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($medicine['name']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="good_for_text">Good For <span class="required">*</span></label>
                    <textarea id="good_for_text" name="good_for_text" required><?php echo htmlspecialchars($medicine['good_for_text']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="price_range">Price Range</label>
                    <input type="text" id="price_range" name="price_range" value="<?php echo htmlspecialchars($medicine['price_range']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="brand_names">Brand Names</label>
                    <textarea id="brand_names" name="brand_names"><?php echo htmlspecialchars($medicine['brand_names']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="back_page_link">Back Page Link</label>
                    <input type="text" id="back_page_link" name="back_page_link" value="<?php echo htmlspecialchars($medicine['back_page_link']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="back_page_text">Back Page Text</label>
                    <input type="text" id="back_page_text" name="back_page_text" value="<?php echo htmlspecialchars($medicine['back_page_text']); ?>">
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="submit-btn">✏️ Update Medicine</button>
                    <a href="admin_medicines.php" class="cancel-btn">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>