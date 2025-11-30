<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin.php');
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
    $back_page_link = $_POST['back_page_link'] ?? 'Medicine.php';
    $back_page_text = $_POST['back_page_text'] ?? 'Back to Medicines';
    
if (!empty($name) && !empty($good_for_text)) {
    // Generate slug
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

    // Escape input
    $name = $conn->real_escape_string($name);
    $slug = $conn->real_escape_string($slug);
    $good_for_text = $conn->real_escape_string($good_for_text);
    $price_range = $conn->real_escape_string($price_range);
    $brand_names = $conn->real_escape_string($brand_names);
    $back_page_link = $conn->real_escape_string($back_page_link);
    $back_page_text = $conn->real_escape_string($back_page_text);

    $sql = "INSERT INTO medicines (name, slug, good_for_text, price_range, brand_names, back_page_link, back_page_text) 
            VALUES ('$name', '$slug', '$good_for_text', '$price_range', '$brand_names', '$back_page_link', '$back_page_text')";

    if ($conn->query($sql)) {
        $message = 'Medicine added successfully!';
        $message_type = 'success';
        $_POST = [];
    } else {
        $message = 'Error adding medicine: ' . $conn->error;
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
    <title>Add Medicine - Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        
        .admin-header {
            background: #017E45;
            color: white;
            padding: 20px;
        }
        
        .admin-header .container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logout-btn {
            background: #ff4444;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
        }
        
        .container {
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .back-link {
            margin-bottom: 20px;
        }
        
        .back-link a {
            color: #017E45;
            text-decoration: none;
            font-weight: bold;
        }
        
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .form-container h1 {
            color: #017E45;
            margin-bottom: 30px;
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
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #017E45;
            box-shadow: 0 0 5px rgba(1, 126, 69, 0.3);
        }
        
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        
        .submit-btn {
            background: #017E45;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .submit-btn:hover {
            background: #20d87f;
        }
        
        .cancel-btn {
            background: #666;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .cancel-btn:hover {
            background: #999;
        }
        
        .message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .required {
            color: red;
        }
    </style>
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
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="name">Medicine Name <span class="required">*</span></label>
                    <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="good_for_text">Good For <span class="required">*</span></label>
                    <textarea id="good_for_text" name="good_for_text" required><?php echo htmlspecialchars($_POST['good_for_text'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="price_range">Price Range</label>
                    <input type="text" id="price_range" name="price_range" placeholder="e.g. ₱50 - ₱200" value="<?php echo htmlspecialchars($_POST['price_range'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="brand_names">Brand Names</label>
                    <textarea id="brand_names" name="brand_names"><?php echo htmlspecialchars($_POST['brand_names'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="back_page_link">Back Page Link</label>
                    <input type="text" id="back_page_link" name="back_page_link" value="<?php echo htmlspecialchars($_POST['back_page_link'] ?? 'Medicine.php'); ?>">
                </div>
                
                <div class="form-group">
                    <label for="back_page_text">Back Page Text</label>
                    <input type="text" id="back_page_text" name="back_page_text" value="<?php echo htmlspecialchars($_POST['back_page_text'] ?? 'Back to Medicines'); ?>">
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