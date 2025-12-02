<?php
session_start();

// 1. Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin.php');
    exit;
}

// 2. CHECK PERMISSIONS (Updated)
// Allow if Admin OR if the user has 'perm_symptoms' = 1
if ($_SESSION['role'] !== 'admin' && ($_SESSION['perm_symptoms'] ?? 0) != 1) {
    echo '<div style="text-align: center; margin-top: 50px; font-family: Arial, sans-serif;">';
    echo '<h1 style="color: #dc3545;">⛔ Access Denied</h1>';
    echo '<p>You do not have permission to edit symptoms.</p>';
    echo '<a href="admin_dashboard.php" style="color: #017E45; font-weight: bold;">Return to Dashboard</a>';
    echo '</div>';
    exit;
}

require_once '../backend/medicines.php';

$message = '';
$message_type = '';
$symptom = null;

if (!isset($_GET['id'])) {
    header('Location: admin_symptoms.php');
    exit;
}

$id = intval($_GET['id']);

// CSRF Token handling
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Get symptom data with prepared statement
$stmt = $conn->prepare("SELECT * FROM symptoms WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $symptom = $result->fetch_assoc();
} else {
    $stmt->close();
    $conn->close();
    header('Location: admin_symptoms.php');
    exit;
}

$stmt->close();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $message = 'Security token mismatch. Please try again.';
        $message_type = 'error';
    } else {
        $name = $_POST['name'] ?? '';
        $category = $_POST['category'] ?? '';
        $description = $_POST['description'] ?? '';
        $recommended_medicines = $_POST['recommended_medicines'] ?? '';
        $back_page_link = $_POST['back_page_link'] ?? 'Symptoms.php';
        $back_page_text = $_POST['back_page_text'] ?? 'Back to Symptoms';
        
        if (empty($name) || empty($category) || empty($description)) {
            $message = 'Please fill in all required fields';
            $message_type = 'error';
        } else if (strlen($name) > 100 || strlen($category) > 50) {
            $message = 'Input fields are too long';
            $message_type = 'error';
        } else {
            // Use prepared statement for UPDATE
            $stmt = $conn->prepare("UPDATE symptoms SET 
                                    name = ?, 
                                    category = ?, 
                                    description = ?, 
                                    recommended_medicines = ?,
                                    back_page_link = ?,
                                    back_page_text = ?
                                    WHERE id = ?");
            
            if (!$stmt) {
                $message = 'Database error: ' . $conn->error;
                $message_type = 'error';
            } else {
                $stmt->bind_param("ssssssi", $name, $category, $description, $recommended_medicines, $back_page_link, $back_page_text, $id);
                
                if ($stmt->execute()) {
                    $message = 'Symptom updated successfully!';
                    $message_type = 'success';
                    // Refresh symptom data
                    $stmt_refresh = $conn->prepare("SELECT * FROM symptoms WHERE id = ?");
                    $stmt_refresh->bind_param("i", $id);
                    $stmt_refresh->execute();
                    $result = $stmt_refresh->get_result();
                    $symptom = $result->fetch_assoc();
                    $stmt_refresh->close();
                } else {
                    $message = 'Error updating symptom: ' . $stmt->error;
                    $message_type = 'error';
                }
                
                $stmt->close();
            }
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
    <title>Edit Symptom - Admin</title>
    <link rel="icon" type="image/png" href="../PHOTOS/B4.png">
    <link rel="stylesheet" href="../CSS/admin_edit_symptom.css">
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
            <a href="admin_symptoms.php">← Back to Symptoms</a>
        </div>
        
        <div class="form-container">
            <h1>Edit Symptom</h1>
            
            <?php if ($message): ?>
                <div class="message <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" onsubmit="return confirm('Are you sure you want to update this symptom?');">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                
                <div class="form-group">
                    <label for="name">Symptom Name <span class="required">*</span></label>
                    <input type="text" id="name" name="name" required maxlength="100" value="<?php echo htmlspecialchars($symptom['name']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="category">Category <span class="required">*</span></label>
                    <select id="category" name="category" required>
                        <option value="">-- Select Category --</option>
                        <option value="eye" <?php echo ($symptom['category'] === 'eye') ? 'selected' : ''; ?>>Eye</option>
                        <option value="ear-mouth-throat" <?php echo ($symptom['category'] === 'ear-mouth-throat') ? 'selected' : ''; ?>>Ear/Mouth/Throat</option>
                        <option value="allergy-immune" <?php echo ($symptom['category'] === 'allergy-immune') ? 'selected' : ''; ?>>Allergy & Immune System</option>
                        <option value="nutrition" <?php echo ($symptom['category'] === 'nutrition') ? 'selected' : ''; ?>>Nutrition</option>
                        <option value="gastrointestinal-hepatobiliary" <?php echo ($symptom['category'] === 'gastrointestinal-hepatobiliary') ? 'selected' : ''; ?>>Gastrointestinal & Hepatobiliary System</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="description">Description <span class="required">*</span></label>
                    <textarea id="description" name="description" required><?php echo htmlspecialchars($symptom['description']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="recommended_medicines">Recommended Medicines</label>
                    <textarea id="recommended_medicines" name="recommended_medicines"><?php echo htmlspecialchars($symptom['recommended_medicines']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="back_page_link">Back Page Link</label>
                    <input type="text" id="back_page_link" name="back_page_link" maxlength="255" value="<?php echo htmlspecialchars($symptom['back_page_link']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="back_page_text">Back Page Text</label>
                    <input type="text" id="back_page_text" name="back_page_text" maxlength="100" value="<?php echo htmlspecialchars($symptom['back_page_text']); ?>">
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="submit-btn">✏️ Update Symptom</button>
                    <a href="admin_symptoms.php" class="cancel-btn">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>