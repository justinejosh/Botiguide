<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin.php');
    exit;
}

// Verify session token
if (!isset($_SESSION['session_token'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Connect to database
require_once '../backend/medicines.php';

// Check connection
if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}

// Get medicine count
$medicine_result = $conn->query("SELECT COUNT(*) as count FROM medicines");
if ($medicine_result) {
    $medicine_row = $medicine_result->fetch_assoc();
    $medicine_count = $medicine_row['count'];
} else {
    $medicine_count = 0;
}

// Get symptom count
$symptom_result = $conn->query("SELECT COUNT(*) as count FROM symptoms");
if ($symptom_result) {
    $symptom_row = $symptom_result->fetch_assoc();
    $symptom_count = $symptom_row['count'];
} else {
    $symptom_count = 0;
}

$conn->close();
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
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }
        
        .admin-header {
            background: #017E45;
            color: white;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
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
            transition: background 0.3s;
        }
        
        .logout-btn:hover {
            background: #cc0000;
        }
        
        .dashboard-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-card h3 {
            color: #017E45;
            margin-bottom: 15px;
        }
        
        .stat-card .number {
            font-size: 48px;
            font-weight: bold;
            color: #333;
        }
        
        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .action-card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-left: 5px solid #017E45;
        }
        
        .action-card h2 {
            color: #017E45;
            margin-bottom: 10px;
        }
        
        .action-card p {
            color: #666;
            margin-bottom: 20px;
        }
        
        .action-links {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .action-links a {
            background: #017E45;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s;
        }
        
        .action-links a:hover {
            background: #20d87f;
        }
        
        .view-site-btn {
            background: #007bff;
            color: white;
            padding: 12px 30px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
            transition: background 0.3s;
        }
        
        .view-site-btn:hover {
            background: #0056b3;
        }
        
        .center-text {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="container">
            <h1>🏥 BotiGuide Admin Dashboard</h1>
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
                    <a href="admin_medicines.php">View All Medicines</a>
                    <a href="admin_add_medicine.php">➕ Add New Medicine</a>
                </div>
            </div>
            
            <div class="action-card">
                <h2>🤒 Manage Symptoms</h2>
                <p>Add, edit, or delete symptoms from the database</p>
                <div class="action-links">
                    <a href="admin_symptoms.php">View All Symptoms</a>
                    <a href="admin_add_symptom.php">➕ Add New Symptom</a>
                </div>
            </div>
        </div>
        
        <div class="center-text">
            <a href="index.php" class="view-site-btn"> View Public Site</a>
        </div>
    </div>
</body>
</html>