<?php
require_once '../backend/symptoms.php';

// 1. Fetch Specific Symptoms
$sql_symptoms = "SELECT id, name, category FROM symptoms WHERE name IN ('Allergic rhinitis', 'Iron deficiency / anemia', 'Red or itchy eye', 'B-vitamin deficiency', 'Vitamin C & Zinc deficiency')";
$result_symptoms = $conn->query($sql_symptoms);

$symptoms = array();
if ($result_symptoms && $result_symptoms->num_rows > 0) {
    while($row = $result_symptoms->fetch_assoc()) {
        $symptoms[] = $row;
    }
}

// 2. Fetch Specific Medicines
$sql_meds = "SELECT id, name, good_for_text FROM medicines WHERE name IN ('Diatabs Advance', 'Montelukast', 'Cetirizine')";
$result_meds = $conn->query($sql_meds);

$medicines = array();
if ($result_meds && $result_meds->num_rows > 0) {
    while($row = $result_meds->fetch_assoc()) {
        $medicines[] = $row;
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
    <link rel="stylesheet" href="../CSS/botiguide.css">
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
                // Uses ID for safer linking
                echo '<button onclick="goToDefinition(' . $symptom['id'] . ')">' . htmlspecialchars($symptom['name']) . '</button>';
            }
            ?>
            <a href="Symptoms.php" id="More-button">More...</a>
        </div>
    </section>

<section id="medicine-section">
        <h2>Popular Medicines</h2>
        <div class="medicine-buttons">
            
            <?php foreach($medicines as $med): ?>
                <?php
                    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $med['name'])));
                ?>
                
                <button onclick="window.location.href='MedDefinitions.php?medicine=<?php echo $slug; ?>'" class="medicine-button">
                    <h3><?php echo htmlspecialchars($med['name']); ?></h3>
                    <p><?php echo substr(htmlspecialchars($med['good_for_text']), 0, 30) . '...'; ?></p>
                </button>
            <?php endforeach; ?>

            <button class="locate-pharmacy-btn" onclick="window.location.href='location.php'">
                Locate Ospital ng Cabuyao
            </button>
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
    // 1. This handles the Symptom Clicks
    function goToDefinition(symptomId) {
      // Redirects to SymptomDefinitions.php with the ID
      window.location.href = `SymptomDefinitions.php?symptom=${symptomId}`;
    }
    
    // 2. Secret Admin Access (Type 'admin' or triple-click logo)
    let keysPressed = new Set();
    const secretKeys = ['a', 'd', 'm', 'i', 'n'];
    
    document.addEventListener('keydown', (e) => {
        keysPressed.add(e.key.toLowerCase());
        
        if (secretKeys.every(key => keysPressed.has(key))) {
            document.getElementById('adminAccess').classList.add('visible');
        }
    });
    
    document.addEventListener('keyup', (e) => {
        keysPressed.delete(e.key.toLowerCase());
    });
    
    let logoClicks = 0;
    document.getElementById('logo-botiguide').addEventListener('click', () => {
        logoClicks++;
        if (logoClicks === 3) {
            document.getElementById('adminAccess').classList.add('visible');
            logoClicks = 0;
        }
        setTimeout(() => logoClicks = 0, 1000);
    });
    </script>
</body>
</html>