<?php
// 1. Start Session & Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// 2. Security Checks
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin.php');
    exit;
}

// 3. Database Connection & Counts
require_once '../backend/medicines.php'; // Ensure this path is correct for your DB connection

$medicine_count = 0;
$symptom_count = 0;

if ($conn) {
    // Get medicine count
    $result = $conn->query("SELECT COUNT(*) as count FROM medicines");
    if ($result) {
        $row = $result->fetch_assoc();
        $medicine_count = $row['count'];
    }

    // Get symptom count
    $result = $conn->query("SELECT COUNT(*) as count FROM symptoms");
    if ($result) {
        $row = $result->fetch_assoc();
        $symptom_count = $row['count'];
    }
    
    $conn->close();
}

// 4. Safe Role Handling (Fixes the error you saw)
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : 'admin'; // Default to admin if undefined
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - BotiGuide</title>
    <link rel="icon" type="image/png" href="../PHOTOS/B4.png">
    <link rel="stylesheet" href="../CSS/admin_dashboard.css">
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <div class="header-title">
                🏥 BotiGuide <?php echo ucfirst($user_role); ?> Dashboard
            </div>
            <a href="admin_logout.php" class="logout-btn">Logout</a>
        </div>
    </header>
    
    <div class="dashboard-container">
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Medicines</h3>
                <div class="number"><?php echo $medicine_count; ?></div>
            </div>
            
            <div class="stat-card">
                <h3>Total Symptoms</h3>
                <div class="number"><?php echo $symptom_count; ?></div>
            </div>
        </div>
        
        <div class="action-grid">
            <div class="action-card">
                <h2>💊 Manage Medicines</h2>
                <p>Add, edit, or delete medicines from the database</p>
                <div class="action-links">
                    <a href="admin_medicines.php" class="btn-green">View All Medicines</a>
                    
                    <?php if ($user_role === 'admin'): ?>
                        <a href="admin_add_medicine.php" class="btn-green">➕ Add New Medicine</a>
                    <?php endif; ?> 
                </div>
            </div>
            
            <div class="action-card">
                <h2>🤒 Manage Symptoms</h2>
                <p>Add, edit, or delete symptoms from the database</p>
                <div class="action-links">
                    <a href="admin_symptoms.php" class="btn-green">View All Symptoms</a>
                    
                    <?php if ($user_role === 'admin'): ?>
                        <a href="admin_add_symptom.php" class="btn-green">➕ Add New Symptom</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php if ($user_role === 'admin'): ?>
            <div class="action-card">
                <h2>👥 Manage Users</h2>
                <p>Add pharmacists and manage their permissions</p>
                <div class="action-links">
                    <a href="admin_manage_users.php" class="btn-green">Manage Users & Roles</a>
                </div>
            </div>
    <?php endif; ?>
        </div>
        
        <div class="view-site-container">
            <a href="index.php" class="view-site-btn">View Public Site</a>
        </div>
    </div>
</body>
</html>