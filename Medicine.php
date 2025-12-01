<?php
// Include database connection
require_once '../backend/medicines.php';

// Fetch all medicines from database
$sql = "SELECT id, name, slug, good_for_text FROM medicines ORDER BY name ASC";
$result = $conn->query($sql);

$medicines = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $medicines[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BotiGuide</title>
    <link rel="stylesheet" href="../CSS/Medicine.css">
    <link rel="icon" type="image/png" href="../PHOTOS/B4.png">
</head>
<body>
    <header>
        <div class="navbar-container">
            <div class="logo">
                <img src="../PHOTOS/botiguideness.png" alt="botiguide-logo" id="logo-botiguide"/>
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

    <section id="medicine-header">
        <div class="medicine-upper">
            <h1 id="Medicine">Medicine</h1>
            <p>Enter your medication here.</p>
            <input type="text" id="medicine-search" placeholder="Search for medication.." onkeyup="filterMedicines()" />
        </div>
    </section>
    
    <section id="medicine-categories">
        <div class="medicine-category">
            <!-- Categories temporarily hidden until database structure is confirmed -->
        </div>
    </section>
    
    <section id="medicine-hero">
        <div class="medicine-main">
            <?php if (empty($medicines)): ?>
                <p class="no-medicines">No medicines found in the database.</p>
            <?php else: ?>
                <?php foreach ($medicines as $medicine): ?>
                    <button 
                        class="medicine-btn" 
                        data-name="<?php echo htmlspecialchars(strtolower($medicine['name'])); ?>"
                        data-goodfor="<?php echo htmlspecialchars(strtolower($medicine['good_for_text'] ?? '')); ?>"
                        onclick="goToMedicineDefinition('<?php echo htmlspecialchars($medicine['slug']); ?>')">
                        <?php echo htmlspecialchars($medicine['name']); ?>
                    </button>
                <?php endforeach; ?>
            <?php endif; ?>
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
    
    <script src="MedScript.js"></script>
    <script>
        // Filter medicines by search input
        function filterMedicines() {
            const searchInput = document.getElementById('medicine-search').value.toLowerCase();
            const buttons = document.querySelectorAll('.medicine-btn');
            
            buttons.forEach(button => {
                const medicineName = button.getAttribute('data-name');
                const goodFor = button.getAttribute('data-goodfor');
                
                // Search in both name and good_for_text
                if (medicineName.includes(searchInput) || goodFor.includes(searchInput)) {
                    button.style.display = '';
                } else {
                    button.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>
<?php
// Close database connection
$conn->close();
?>