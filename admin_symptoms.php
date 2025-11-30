<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin.php');
    exit;
}

require_once '../backend/medicines.php';

$message = '';
$message_type = '';

// Handle delete with prepared statement
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Use prepared statement
    $stmt = $conn->prepare("DELETE FROM symptoms WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $message = 'Symptom deleted successfully!';
        $message_type = 'success';
    } else {
        $message = 'Error deleting symptom: ' . $stmt->error;
        $message_type = 'error';
    }
    
    $stmt->close();
}

// Get all symptoms with prepared statement
$stmt = $conn->prepare("SELECT id, name, category, description FROM symptoms ORDER BY category ASC, name ASC");
$stmt->execute();
$result = $stmt->get_result();

$symptoms = array();
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $symptoms[] = $row;
    }
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Symptoms - Admin</title>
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
        
        .category-badge {
            background: #017E45;
            color: white;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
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
            <h1>Manage Symptoms</h1>
            <a href="admin_add_symptom.php" class="add-btn">➕ Add New Symptom</a>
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
                    <th>Category</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($symptoms as $symptom): ?>
                <tr>
                    <td><?php echo htmlspecialchars($symptom['id']); ?></td>
                    <td><?php echo htmlspecialchars($symptom['name']); ?></td>
                    <td><span class="category-badge"><?php echo htmlspecialchars($symptom['category']); ?></span></td>
                    <td><?php echo htmlspecialchars(substr($symptom['description'], 0, 50)) . '...'; ?></td>
                    <td>
                        <div class="action-links">
                            <a href="admin_edit_symptom.php?id=<?php echo htmlspecialchars($symptom['id']); ?>" class="edit-btn">Edit</a>
                            <a href="?delete=<?php echo htmlspecialchars($symptom['id']); ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this symptom?')">Delete</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>