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
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            color: #333;
        }
        
        /* HEADER STYLES */
        .admin-header {
            background: #017E45;
            color: white;
            padding: 15px 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .admin-header .container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: bold;
        }
        
        .logout-btn {
            background: #ff4444;
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            transition: background 0.3s;
        }
        
        .logout-btn:hover {
            background: #cc0000;
        }
        
        /* DASHBOARD LAYOUT */
        .dashboard-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        /* STATS CARDS (Top Row) */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            text-align: center;
        }
        
        .stat-card h3 {
            color: #017E45;
            margin-bottom: 10px;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .stat-card .number {
            font-size: 48px;
            font-weight: bold;
            color: #333;
        }
        
        /* ACTION CARDS (Bottom Row) */
        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .action-card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border-left: 5px solid #017E45;
        }
        
        .action-card h2 {
            color: #017E45;
            margin-bottom: 10px;
            font-size: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .action-card p {
            color: #666;
            margin-bottom: 25px;
            font-size: 14px;
        }
        
        /* BUTTONS */
        .action-links {
            display: flex;
            gap: 15px;
        }
        
        .btn-green {
            background: #017E45;
            color: white;
            padding: 10px 20px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            transition: background 0.3s;
            display: inline-block;
        }
        
        .btn-green:hover {
            background: #20d87f;
        }

        .view-site-container {
            text-align: center;
            margin-top: 50px;
        }
        
        .view-site-btn {
            background: #007bff;
            color: white;
            padding: 12px 40px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s;
        }
        
        .view-site-btn:hover {
            background: #0056b3;
        }
    </style>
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
        </div>
        
        <div class="view-site-container">
            <a href="index.php" class="view-site-btn">View Public Site</a>
        </div>
    </div>
</body>
</html>