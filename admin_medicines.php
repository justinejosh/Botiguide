<?php
session_start();

// 1. Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin.php');
    exit;
}

require_once '../backend/medicines.php';

// 2. DEFINE PERMISSION LOGIC
$can_manage = ($_SESSION['role'] === 'admin' || ($_SESSION['perm_medicines'] ?? 0) == 1);

$message = '';
$message_type = '';

// 3. HANDLE DELETION
if (isset($_GET['delete']) && $can_manage) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM medicines WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = 'Medicine deleted successfully!';
        $message_type = 'success';
    } else {
        $message = 'Error deleting medicine: ' . $stmt->error;
        $message_type = 'error';
    }
    $stmt->close();
}

// --- 4. NEW: SEARCH LOGIC ---
$search = $_GET['search'] ?? ''; // Get search term if it exists

if (!empty($search)) {
    // If searching, look in Name OR Good For text
    $stmt = $conn->prepare("SELECT * FROM medicines WHERE name LIKE ? OR good_for_text LIKE ? ORDER BY name ASC");
    $searchTerm = "%" . $search . "%"; // Add wildcards for partial matches
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
} else {
    // If not searching, show all
    $stmt = $conn->prepare("SELECT * FROM medicines ORDER BY name ASC");
}

$stmt->execute();
$result = $stmt->get_result();
$medicines = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $medicines[] = $row;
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
    <title>Manage Medicines - Admin</title>
    <link rel="stylesheet" href="../CSS/admin_medicines.css">
    <link rel="icon" type="image/png" href="../PHOTOS/B4.png">
    <style>
        /* CSS for the Search Bar */
        .search-container {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .search-input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .search-btn {
            background: #017E45;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        .clear-btn {
            background: #6c757d;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            display: flex;
            align-items: center;
        }
        .search-btn:hover { background: #1e9e5e; }
        .clear-btn:hover { background: #5a6268; }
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
            <?php if ($can_manage): ?>
                <a href="admin_add_medicine.php" class="add-btn">➕ Add New Medicine</a>
            <?php endif; ?>
        </div>

        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="GET" action="" class="search-container">
            <input type="text" name="search" class="search-input" placeholder="Search by medicine name or symptom..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="search-btn">🔍 Search</button>
            <?php if(!empty($search)): ?>
                <a href="admin_medicines.php" class="clear-btn">Clear</a>
            <?php endif; ?>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Good For</th>
                    <th>Price Range</th>
                    <?php if ($can_manage): ?><th>Actions</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($medicines)): ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding: 20px;">No medicines found matching "<?php echo htmlspecialchars($search); ?>"</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($medicines as $medicine): ?>
                    <tr>
                        <td><?php echo $medicine['id']; ?></td>
                        <td><?php echo htmlspecialchars($medicine['name']); ?></td>
                        <td><?php echo substr(htmlspecialchars($medicine['good_for_text']), 0, 40) . '...'; ?></td>
                        <td><?php echo htmlspecialchars($medicine['price_range']); ?></td>
                        
                        <?php if ($can_manage): ?>
                        <td>
                            <div class="action-links">
                                <a href="admin_edit_medicine.php?id=<?php echo $medicine['id']; ?>" class="edit-btn">Edit</a>
                                <a href="?delete=<?php echo $medicine['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
                            </div>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>