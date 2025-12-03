<?php
session_start();

// 1. Check Login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin.php');
    exit;
}

require_once '../backend/medicines.php';

// 2. DEFINE PERMISSION LOGIC
$can_manage = ($_SESSION['role'] === 'admin' || ($_SESSION['perm_symptoms'] ?? 0) == 1);

$message = '';
$message_type = '';

// 3. HANDLE DELETION
if (isset($_GET['delete']) && $can_manage) {
    $id = intval($_GET['delete']);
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

// --- 4. SEARCH & FILTER LOGIC ---
$search = $_GET['search'] ?? '';
$category_filter = $_GET['category'] ?? '';

// Start the query
$sql = "SELECT * FROM symptoms WHERE 1=1";
$params = [];
$types = "";

// If Search Text exists
if (!empty($search)) {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $searchTerm = "%" . $search . "%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $types .= "ss";
}

// If Category Filter exists
if (!empty($category_filter)) {
    $sql .= " AND category = ?";
    $params[] = $category_filter;
    $types .= "s";
}

$sql .= " ORDER BY name ASC";

// Prepare and Execute Dynamic Query
$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$symptoms = [];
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
    <link rel="stylesheet" href="../CSS/admin_symptoms.css">
    <link rel="icon" type="image/png" href="../PHOTOS/B4.png">
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <h1>🏥 BotiGuide Admin</h1>
            <a href="admin_logout.php" class="logout-btn" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
        </div>
    </header>
    
    <div class="container">
        <div class="back-link">
            <a href="admin_dashboard.php">← Back to Dashboard</a>
        </div>
        
        <div class="page-header">
            <h1>Manage Symptoms</h1>
            <?php if ($can_manage): ?>
                <a href="admin_add_symptom.php" class="add-btn">➕ Add New Symptom</a>
            <?php endif; ?>
        </div>
        
        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <form method="GET" action="" class="search-container">
            <input type="text" name="search" class="search-input" placeholder="Search name or description..." value="<?php echo htmlspecialchars($search); ?>">
            
            <select name="category" class="search-select">
                <option value="">All Categories</option>
                <option value="eye" <?php echo ($category_filter === 'eye') ? 'selected' : ''; ?>>Eye</option>
                <option value="ear-mouth-throat" <?php echo ($category_filter === 'ear-mouth-throat') ? 'selected' : ''; ?>>Ear, Mouth & Throat</option>
                <option value="allergy-immune" <?php echo ($category_filter === 'allergy-immune') ? 'selected' : ''; ?>>Allergy & Immune</option>
                <option value="nutrition" <?php echo ($category_filter === 'nutrition') ? 'selected' : ''; ?>>Nutrition</option>
                <option value="gastrointestinal-hepatobiliary" <?php echo ($category_filter === 'gastrointestinal-hepatobiliary') ? 'selected' : ''; ?>>Gastrointestinal & Hepatobiliary</option>
            </select>

            <button type="submit" class="search-btn">🔍 Filter</button>
            
            <?php if(!empty($search) || !empty($category_filter)): ?>
                <a href="admin_symptoms.php" class="clear-btn">Clear</a>
            <?php endif; ?>
        </form>
        
        <table>
            <thead>
                <tr>
                    <th width="5%">ID</th>
                    <th width="20%">Name</th>
                    <th width="15%">Category</th>
                    <th width="40%">Description</th>
                    <?php if ($can_manage): ?><th width="20%">Actions</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($symptoms)): ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding: 20px;">
                            No symptoms found matching your search.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach($symptoms as $symp): ?>
                    <tr>
                        <td><?php echo $symp['id']; ?></td>
                        <td><?php echo htmlspecialchars($symp['name']); ?></td>
                        <td>
                            <span class="cat-badge cat-<?php echo htmlspecialchars($symp['category']); ?>">
                                <?php echo htmlspecialchars($symp['category']); ?>
                            </span>
                        </td>
                        <td><?php echo substr(htmlspecialchars($symp['description']), 0, 80) . '...'; ?></td>
                        
                        <?php if ($can_manage): ?>
                        <td>
                            <div class="action-links">
                                <a href="admin_edit_symptom.php?id=<?php echo $symp['id']; ?>" class="edit-btn">Edit</a>
                                <a href="?delete=<?php echo $symp['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this symptom?')">Delete</a>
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