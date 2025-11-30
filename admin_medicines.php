<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin.php');
    exit;
}

require_once '../backend/medicines.php';

$message = '';
$message_type = '';

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($conn->query("DELETE FROM medicines WHERE id = $id")) {
        $message = 'Medicine deleted successfully!';
        $message_type = 'success';
    } else {
        $message = 'Error deleting medicine: ' . $conn->error;
        $message_type = 'error';
    }
}

// Get all medicines
$sql = "SELECT * FROM medicines ORDER BY name ASC";
$result = $conn->query($sql);

$medicines = array();
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $medicines[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Medicines - Admin</title>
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
            max-width: 1200px;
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
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .page-header h1 {
            color: #017E45;
        }
        
        .add-btn {
            background: #017E45;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }
        
        .add-btn:hover {
            background: #20d87f;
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
        
        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        table th {
            background: #017E45;
            color: white;
            padding: 15px;
            text-align: left;
        }
        
        table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        
        table tr:hover {
            background: #f9f9f9;
        }
        
        .action-links {
            display: flex;
            gap: 10px;
        }
        
        .edit-btn, .delete-btn {
            padding: 8px 12px;
            border-radius: 3px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            border: none;
        }
        
        .edit-btn {
            background: #007bff;
            color: white;
        }
        
        .edit-btn:hover {
            background: #0056b3;
        }
        
        .delete-btn {
            background: #dc3545;
            color: white;
        }
        
        .delete-btn:hover {
            background: #c82333;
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
            <a href="admin_dashboard.php">← Back to Dashboard</a>
        </div>
        
        <div class="page-header">
            <h1>Manage Medicines</h1>
            
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="admin_add_medicine.php" class="add-btn">➕ Add New Medicine</a>
            <?php endif; ?>
            
        </div>
        
        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Good For</th>
                    <th>Price Range</th>
                    <th>Brand Names</th>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <th>Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach($medicines as $medicine): ?>
                <tr>
                    <td><?php echo $medicine['id']; ?></td>
                    <td><?php echo htmlspecialchars($medicine['name']); ?></td>
                    <td><?php echo substr(htmlspecialchars($medicine['good_for_text']), 0, 40) . '...'; ?></td>
                    <td><?php echo htmlspecialchars($medicine['price_range']); ?></td>
                    <td><?php echo substr(htmlspecialchars($medicine['brand_names']), 0, 30) . '...'; ?></td>
                    
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                    <td>
                        <div class="action-links">
                            <a href="admin_edit_medicine.php?id=<?php echo $medicine['id']; ?>" class="edit-btn">Edit</a>
                            <a href="?delete=<?php echo $medicine['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
                        </div>
                    </td>
                    <?php endif; ?>
                    
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>