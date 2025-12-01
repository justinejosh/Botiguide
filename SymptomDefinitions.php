<?php
require_once '../backend/symptoms.php';

// 1. Check for 'id' instead of 'symptom' name
if (isset($_GET['id'])) {
    $symptomId = intval($_GET['id']); // intval makes it secure (numbers only)
} else {
    $symptomId = null;
}

if ($symptomId) {
    // 2. Simple, Error-Proof Query using ID
    $sql = "SELECT id, name, category, description, recommended_medicines, back_page_link, back_page_text 
            FROM symptoms 
            WHERE id = $symptomId
            LIMIT 1";
} else {
    // If no ID is provided, show all
    $sql = "SELECT id, name, category, description, recommended_medicines, back_page_link, back_page_text 
            FROM symptoms 
            ORDER BY category ASC, name ASC";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BotiGuide - Symptom Details</title>
    <link rel="stylesheet" href="../CSS/definitions.css">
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

    <section id="definitions-header">
        <div class="symptoms-upper">
            <h1 id="symptoms">Want to know more about your Symptom?</h1>
        </div>
    </section>

    <section id="definitions-hero">
        <?php
        ini_set('display_errors', 1);
        error_reporting(E_ALL);

        if ($result && $result->num_rows > 0) {
            if ($symptomId) {
                $row = $result->fetch_assoc();
                echo '<div class="symptom-container">';
                echo '    <h3>What is ' . htmlspecialchars($row["name"]) . '?</h3>';
                echo '    <p>' . htmlspecialchars($row["description"]) . '</p>';
                echo '    <p><strong>Recommended Medicines:</strong> ' . htmlspecialchars($row["recommended_medicines"]) . '</p>';
                echo '    <div class="button-container">';
                echo '        <a href="' . htmlspecialchars($row["back_page_link"]) . '" id="nav-symptom" class="nav-button">← ' . htmlspecialchars($row["back_page_text"]) . '</a>';
                echo '        <a href="Medicine.php" id="nav-medicine" class="nav-button">Go to Medicines →</a>';
                echo '    </div>';
                echo '</div>';
            } else {
                $current_category = '';
                $category_display = array(
                    'general' => 'General/Whole Body',
                    'respiratory' => 'Respiratory',
                    'digestive' => 'Digestive',
                    'muscle-pain' => 'Muscle Pain',
                    'skin' => 'Skin',
                    'mouth' => 'Mouth'
                );

                while($row = $result->fetch_assoc()) {
                    if ($current_category !== $row["category"]) {
                        if ($current_category !== '') {
                            echo '</div>';
                        }
                        $current_category = $row["category"];
                        echo '<div class="' . htmlspecialchars($row["category"]) . '">';
                        echo '<h2>' . htmlspecialchars($category_display[$row["category"]]) . '</h2>';
                    }

                    echo '<div id="' . htmlspecialchars(str_replace(' ', '-', strtolower($row["name"]))) . '" class="symptom">';
                    echo '    <h3>What is ' . htmlspecialchars($row["name"]) . '?</h3>';
                    echo '    <p>' . htmlspecialchars($row["description"]) . '</p>';
                    echo '    <p><strong>Recommended Medicines:</strong> ' . htmlspecialchars($row["recommended_medicines"]) . '</p>';
                    echo '    <div class="button-container">';
                    echo '        <a href="' . htmlspecialchars($row["back_page_link"]) . '" id="nav-symptom" class="nav-button">← ' . htmlspecialchars($row["back_page_text"]) . '</a>';
                    echo '        <a href="Medicine.html" id="nav-medicine" class="nav-button">Go to Medicines →</a>';
                    echo '    </div>';
                    echo '</div>';
                }
                echo '</div>';
            }
        } else {
            echo "No symptoms found in the database.";
        }
        
        $conn->close();
        ?>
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
</body>
</html>