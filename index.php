<?php
require_once '../backend/symptoms.php';

$sql = "SELECT id, name, category FROM symptoms WHERE name IN ('Fever', 'Cough', 'Headache', 'Fatigue', 'Runny Nose', 'Diarrhea', 'Constipation', 'Sore Throat', 'Dizziness', 'Sneezing', 'Toothache', 'Rashes') ORDER BY FIELD(name, 'Fever', 'Cough', 'Headache', 'Fatigue', 'Runny Nose', 'Diarrhea', 'Constipation', 'Sore Throat', 'Dizziness', 'Sneezing', 'Toothache', 'Rashes')";

$result = $conn->query($sql);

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
    <link rel="stylesheet" href="botiguide.css">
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
                    <li><a href="index.php">Home</a></li>
                    <li><a href="Symptoms.php">Symptoms</a></li>
                    <li><a href="Medicine.html">Medicines</a></li>
                    <li><a href="#">Location</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section id="hero-section">
        <div class="hero-content">
            <h1>Welcome to BotiGuide!</h1>
            <p>Your partner in locating the best botika for you.</p>
        </div>
    </section>

    <section id="symptom-section">
        <h2>Find Medicine by Symptom</h2>
        <p>Choose a symptom below to see recommended medicines. <br>
           <small>Note: If unsure, consult a medical professional first.</small>
        </p>
        <div class="symptom-buttons">
            <?php
            foreach($symptoms as $symptom) {
                $symptomId = strtolower(str_replace(' ', '-', $symptom['name']));
                echo '<button onclick="goToDefinition(\'' . $symptomId . '\')">' . htmlspecialchars($symptom['name']) . '</button>';
            }
            ?>
            <a href="Symptoms.php" id="More-button">More...</a>
        </div>
    </section>

    <section id="medicine-section">
        <h2>Popular Medicines</h2>
        <div class="medicine-buttons">
            <button onclick="window.location.href='Medicine.html'"class="medicine-button">
                <h3>Paracetamol</h3>
                <p>For fever & headache</p>
            </button>
            <button onclick="window.location.href='Medicine.html'" class="medicine-button">
                <h3>Antihistamine</h3>
                <p>For allergic reaction.</p>
            </button>
            <button onclick="window.location.href='Medicine.html'"class="medicine-button">
                <h3>Amoxicillin</h3>
                <p>For bacterial infections (prescription)</p>
            </button>
            <button class="locate-pharmacy-btn">Locate Ospital ng Ganito</button>
        </div>
    </section>

    <section class="about-section">
        <h2>About BotiGuide</h2>
        <p class="about-description">
            BotiGuide is a free website to help fellow Filipinos find reliable over-the-counter medicines 
            and locate nearby pharmacies to save time in finding one. The content is informational and 
            people should not rely on them. Always seek professional advice.
        </p>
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
    function goToDefinition(symptomId) {
      window.location.href = `SymptomDefinitions.php?symptom=${symptomId}`;
    }
    </script>
</body>
</html>