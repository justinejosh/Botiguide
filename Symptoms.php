<?php
// 1. Setup and Error Handling
ini_set('display_errors', 1);
error_reporting(E_ALL);

$backend_path = '../backend/symptoms.php';
if (!file_exists($backend_path)) {
    die("ERROR: Backend file not found at: " . __DIR__ . '/' . $backend_path);
}

require_once $backend_path;

// 2. Fetch all symptoms with ID
$sql = "SELECT id, name, category FROM symptoms ORDER BY category ASC, name ASC";
$result = $conn->query($sql);

if (!$result) {
    die("Database query error: " . $conn->error);
}

$symptoms = array();
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $symptoms[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BotiGuide - Symptoms</title>
    <link rel="stylesheet" href="../CSS/symptoms.css">
    <link rel="icon" type="image/png" href="../PHOTOS/B4.png">
</head>
<body>
    <header>
        <div class="navbar-container">
            <div class="logo">
                <img src="botiguideness.png" alt="botiguide-logo" id="logo-botiguide"/>
            </div>
            <nav>
                <ul class="navbar-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="Symptoms.php">Symptoms</a></li>
                    <li><a href="Medicine.php">Medicines</a></li>
                    <li><a href="location.php">Location</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section id="symptoms-header">
        <div class="symptoms-upper">
            <h1 id="symptoms">Symptoms</h1>
            <p>Enter your symptom here.</p>
            <input type="text" id="search-symptom" onkeyup="filterSymptoms()" placeholder="Search for symptom..." />
        </div>
    </section>

    <section id="symptoms-hero">
        <div class="symptoms-main" id="symptoms-list">
            <?php
            foreach($symptoms as $symptom) {
                // FIX: Use the ID (number) instead of the Name
                // We also add a 'data-name' attribute to help the search bar find this button
                echo '<button onclick="goToDefinition(' . $symptom['id'] . ')" class="symptom-btn" data-name="' . strtolower($symptom['name']) . '">' . htmlspecialchars($symptom['name']) . '</button>';
            }
            ?>
        </div>
    </section>

    <footer>
        <div class="footer-wrapper">
            <div class="footer-column">
                <h3>BotiGuide</h3>
                <p>Your partner in locating the best botika for you.</p>
            </div>

            <div class="footer-column">
                <h3>Legal</h3>
                <p>The content is informational and people should not rely on them.<br>
                   Always seek professional advice.</p>
            </div>

            <div class="footer-column">
                <h3>Connect with us!</h3>
                <p>Facebook: Hell yeah</p>
                <p>Instagram: Hell yeah</p>
                <p>Viber: Hell Yeah</p>
                <p>Email: Hell Yeah</p>
            </div>
        </div>
    </footer>

    <script>
    // FIX: Function now accepts an ID (number)
    function goToDefinition(id) {
        // Redirects to SymptomDefinitions.php?id=5 (Cleaner and safer)
        window.location.href = `SymptomDefinitions.php?id=${id}`;
    }

    // BONUS: Search Filter Script
    function filterSymptoms() {
        var input = document.getElementById("search-symptom");
        var filter = input.value.toLowerCase();
        var container = document.getElementById("symptoms-list");
        var buttons = container.getElementsByClassName("symptom-btn");

        for (var i = 0; i < buttons.length; i++) {
            var txtValue = buttons[i].getAttribute("data-name");
            if (txtValue.indexOf(filter) > -1) {
                buttons[i].style.display = "";
            } else {
                buttons[i].style.display = "none";
            }
        }
    }
    </script>
</body>
</html>