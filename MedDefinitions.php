<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BotiGuide</title>
    <link rel="stylesheet" href="../CSS/MedDefinitions.css">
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
            <h1 id="symptoms">Want to know more about your Medicine?</h1>
        </div>
    </section>

    <section id="definitions-hero">

        <?php
        require_once '../backend/medicines.php';

        $sql = "SELECT id, name, slug, good_for_text, price_range, brand_names, back_page_link, back_page_text 
                FROM medicines 
                ORDER BY name ASC";
                
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {

            while($row = $result->fetch_assoc()) {
                // Use slug instead of id for the div ID
                echo '<div id="' . htmlspecialchars($row["slug"]) . '" class="medicine">';
                echo '    <h2>' . htmlspecialchars($row["name"]) . '</h2>';
                echo '    <p>Good for: ' . htmlspecialchars($row["good_for_text"]) . '</p>';
                echo '    <p>Price Range: ' . htmlspecialchars($row["price_range"]) . '</p>';
                echo '    <p>Brand Names: ' . htmlspecialchars($row["brand_names"]) . '</p>';
                echo '    <div class="button-container">';
                echo '            <a href="' . htmlspecialchars($row["back_page_link"]) . '" id="nav-medicine" class="nav-button">← ' . htmlspecialchars($row["back_page_text"]) . '</a>';
                echo '            <a href="location.php" id="nav-location" class="nav-button">Go to Locations →</a>';
                echo '    </div>';
                echo '</div>';
            }
        } else {
            echo "No medicines found in the database.";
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
    <script src="MedScript.js"></script>
</body>
</html>