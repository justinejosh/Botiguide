<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$backend_path = '../backend/symptoms.php';
if (!file_exists($backend_path)) {
    die("ERROR: Backend file not found at: " . __DIR__ . '/' . $backend_path);
}

require_once $backend_path;

// Get all symptoms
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
    <title>BotiGuide</title>
    <link rel="stylesheet" href="symptoms.css">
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

    <section id="symptoms-header">
        <div class="symptoms-upper">
            <h1 id="symptoms">Symptoms</h1>
            <p>Enter your symptom here.</p>
            <input type="text" id="search-symptom" placeholder="Search for symptom..." />
        </div>
    </section>

    <section id="symptoms-categories">
        <div class="symptoms-category">
            <button data-category="general">General/Whole Body</button>
            <button data-category="respiratory">Respiratory</button>
            <button data-category="digestive">Digestive</button>
            <button data-category="muscle-pain">Muscle Pain</button>
            <button data-category="skin">Skin</button>
            <button data-category="mouth">Mouth</button>
        </div>
    </section>

    <section id="symptoms-hero">
        <div class="symptoms-main">
            <?php
            foreach($symptoms as $symptom) {
                $symptomId = strtolower(str_replace(' ', '-', $symptom['name']));
                echo '<button onclick="goToDefinition(\'' . $symptomId . '\')" data-category="' . htmlspecialchars($symptom['category']) . '">' . htmlspecialchars($symptom['name']) . '</button>';
            }
            ?>
        </div>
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

    <script>
    function goToDefinition(symptomId) {
      window.location.href = `SymptomDefinitions.php?symptom=${symptomId}`;
    }

    document.addEventListener("DOMContentLoaded", () => {
      const searchInput = document.getElementById("search-symptom");
      const allSymptomButtons = document.querySelectorAll(".symptoms-main button");
      const categoryButtons = document.querySelectorAll(".symptoms-category button");

      // ---- SEARCH FILTER ----
      searchInput.addEventListener("input", function () {
        const filter = this.value.toLowerCase().trim();
        allSymptomButtons.forEach(button => {
          const text = button.textContent.toLowerCase();
          button.style.visibility = text.includes(filter) ? "visible" : "hidden";
        });
      });

      // ---- CATEGORY FILTER ----
      categoryButtons.forEach(button => {
        button.addEventListener("click", () => {
          const selectedCategory = button.getAttribute("data-category");

          allSymptomButtons.forEach(symptomBtn => {
            const symptomCategory = symptomBtn.getAttribute("data-category");
            symptomBtn.style.visibility = (symptomCategory === selectedCategory) ? "visible" : "hidden";
          });
        });
      });
    });
    </script>
</body>
</html>