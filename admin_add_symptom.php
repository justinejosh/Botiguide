
<?php
session_start();
// NEW CODE (Allows Admin OR Pharmacist with permission)
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin.php');
    exit;
}

// Check: Are you an Admin? OR Do you have the 'perm_symptoms' permission?
if ($_SESSION['role'] !== 'admin' && ($_SESSION['perm_medicines'] ?? 0) != 1) {
    die("Access Denied - You do not have permission to manage symptoms.");
}
require_once '../backend/symptoms.php';
$message = '';
$message_type = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $category = $_POST['category'] ?? '';
    $description = $_POST['description'] ?? '';
    $recommended_medicines = $_POST['recommended_medicines'] ?? '';
    if (!empty($name) && !empty($category) && !empty($description) && !empty($recommended_medicines)) {
        $stmt = $conn->prepare("INSERT INTO symptoms (name, category, description, recommended_medicines, back_page_link, back_page_text) VALUES (?, ?, ?, ?, ?, ?)");
        $back_page_link = 'Symptoms.php';
        $back_page_text = 'Back to Symptoms';
        $stmt->bind_param("ssssss", $name, $category, $description, $recommended_medicines, $back_page_link, $back_page_text);
        if ($stmt->execute()) {
            $message = 'Symptom added successfully!';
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
    <title>Add Symptom - Admin</title>
    <link rel="icon" type="image/png" href="../PHOTOS/B4.png">
    <link rel="stylesheet" href="../CSS/admin_add_symptom.css">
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
            <h1>Add New Symptom</h1>
            <?php if ($message): ?>
                <div class="message <?php echo $message_type; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            <form method="POST" onsubmit="return confirm('Are you sure you want to add this symptom?');">
                <div class="form-group">
                    <label>Symptom Name *</label>
                    <input type="text" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Category *</label>
                    <select name="category" required>
                        <option value="">Select Category</option>
                        <option value="eye">Eye</option>
                        <option value="ear-mouth-throat">Ear/Mouth/Throat</option>
                        <option value="nutrition">Nutrition</option>
                        <option value="allergy-immune">Allergy & Immune</option>
                        <option value="gastrointestinal-hepatobiliary">Gastrointestinal & Hepatobiliary</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Description *</label>
                    <textarea name="description" required><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Recommended Medicines</label>
                    <textarea name="recommended_medicines" required><?php echo htmlspecialchars($_POST['recommended_medicines'] ?? ''); ?></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="submit-btn">➕ Add Symptom</button>
                    <a href="admin_symptoms.php" class="cancel-btn">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>