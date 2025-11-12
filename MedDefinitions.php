<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BotiGuide</title>
    <link rel="stylesheet" href="MedDefinitions.css">
    <link rel="icon" type="image/png" href="B4.png">
</head>
<body>
    <header>
        <div class="navbar-container">
            <div class="logo">
                <img src="botiguideness.png" alt="botiguide-logo" id="logo-botiguide"/>
            </div>
            <nav>
                <ul class="navbar-links">
                    <li><a href="index.html">Home</a></li>
                    <li><a href="Symptoms.php">Symptoms</a></li>
                    <li><a href="Medicine.html">Medicines</a></li> 
                    <li><a href="#">Locations</a></li>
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
        //ini_set('display_errors', 1);
        //ini_set('display_startup_errors', 1);
        //error_reporting(E_ALL);
        require_once '../backend/medicines.php';
        // 2. Prepare your SQL query to get all medicines
        //    (We added the back_page... columns in the last step)
        $sql = "SELECT id, name, good_for_text, price_range, brand_names, back_page_link, back_page_text 
                FROM medicines 
                ORDER BY name ASC";
                
        $result = $conn->query($sql);

        // 3. Check if any results were found
        if ($result && $result->num_rows > 0) {
            
            // 4. Loop through each row (each medicine)
            while($row = $result->fetch_assoc()) {
                
                // 5. Echo (print) the HTML for this medicine,
                //    using your exact column names
                
                echo '<div id="med' . htmlspecialchars($row["id"]) . '" class="medicine">';
                echo '    <h2>' . htmlspecialchars($row["name"]) . '</h2>';
                echo '    <p>Good for: ' . htmlspecialchars($row["good_for_text"]) . '</p>';
                echo '    <p>Price Range: ' . htmlspecialchars($row["price_range"]) . '</p>';
                echo '    <p>Brand Names: ' . htmlspecialchars($row["brand_names"]) . '</p>';
                echo '    <div class="button-container">';
                echo '            <a href="' . htmlspecialchars($row["back_page_link"]) . '" id="nav-medicine" class="nav-button">← ' . htmlspecialchars($row["back_page_text"]) . '</a>';
                echo '            <a href="Location.html" id="nav-location" class="nav-button">Go to Locations →</a>';
                echo '    </div>';
                echo '</div>';
            }
        } else {
            // This will show if your database table is empty
            echo "No medicines found in the database.";
        }
        
        // 6. Close the database connection
        $conn->close();
        ?>

    </section>
    <footer>
        <div class="footer-wrapper">
            <div class="footer-column">
                <h3>BotiGuide</h3>
                <p>Your partner in locating nearby botika/pharmacies around you.</p>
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