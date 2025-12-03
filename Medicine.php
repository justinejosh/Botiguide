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

// --- NEW LOGIC: Group medicines by first letter ---
$grouped_medicines = [];
foreach ($medicines as $medicine) {
    // Get first letter, convert to uppercase. Default to '#' if name is empty
    $firstLetter = isset($medicine['name'][0]) ? strtoupper($medicine['name'][0]) : '#';
    $grouped_medicines[$firstLetter][] = $medicine;
}
// --------------------------------------------------
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BotiGuide</title>
    <link rel="stylesheet" href="../CSS/Medicine.css">
    <link rel="icon" type="image/png" href="../PHOTOS/B4.png">
    
    <style>
        /* Container for a specific letter group (e.g., The "A" section) */
        .alpha-section {
            width: 100%;
            margin-bottom: 30px;
            padding: 0 20px; /* Aligns with your layout */
        }

        /* The Letter Header (A, B, C) */
        .alpha-header {
            font-size: 1.5rem;
            color: #006400; /* Dark Green to match BotiGuide theme */
            border-bottom: 2px solid #e0e0e0;
            margin-bottom: 15px;
            font-weight: bold;
            font-family: Arial, sans-serif;
        }

        /* The grid for buttons within a letter group */
        .medicine-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        /* Ensuring buttons look consistent */
        .medicine-btn {
            /* Keep your existing button styles, but ensuring they don't stretch weirdly */
            flex: 0 1 auto; 
        }
    </style>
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
    
    <section id="medicine-hero">
        <div class="medicine-main" style="display: block;"> <?php if (empty($medicines)): ?>
                <p class="no-medicines">No medicines found in the database.</p>
            <?php else: ?>
                
                <?php foreach ($grouped_medicines as $letter => $group_items): ?>
                    
                    <div class="alpha-section" data-letter="<?php echo $letter; ?>">
                        <div class="alpha-header"><?php echo $letter; ?></div>
                        
                        <div class="medicine-grid">
                            <?php foreach ($group_items as $medicine): ?>
                                <button 
                                    class="medicine-btn" 
                                    data-name="<?php echo htmlspecialchars(strtolower($medicine['name'])); ?>"
                                    data-goodfor="<?php echo htmlspecialchars(strtolower($medicine['good_for_text'] ?? '')); ?>"
                                    onclick="goToMedicineDefinition('<?php echo htmlspecialchars($medicine['slug']); ?>')">
                                    <?php echo htmlspecialchars($medicine['name']); ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                <?php endforeach; ?>
                
                <p id="no-results-msg" style="display:none; text-align:center; margin-top:20px;">No medicines found matching your search.</p>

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
        function filterMedicines() {
            const searchInput = document.getElementById('medicine-search').value.toLowerCase();
            const sections = document.querySelectorAll('.alpha-section');
            let hasGlobalMatch = false;
            
            sections.forEach(section => {
                const buttons = section.querySelectorAll('.medicine-btn');
                let hasVisibleButtonsInThisSection = false;

                buttons.forEach(button => {
                    const medicineName = button.getAttribute('data-name');
                    const goodFor = button.getAttribute('data-goodfor');
                    
                    if (medicineName.includes(searchInput) || goodFor.includes(searchInput)) {
                        button.style.display = '';
                        hasVisibleButtonsInThisSection = true;
                        hasGlobalMatch = true;
                    } else {
                        button.style.display = 'none';
                    }
                });

                // If no buttons are visible in this section (e.g. no "A" medicines match), hide the "A" header
                if (hasVisibleButtonsInThisSection) {
                    section.style.display = '';
                } else {
                    section.style.display = 'none';
                }
            });

            // Show "No results" message if absolutely nothing matches
            const noResultsMsg = document.getElementById('no-results-msg');
            if (noResultsMsg) {
                noResultsMsg.style.display = hasGlobalMatch ? 'none' : 'block';
            }
        }
    </script>
</body>
</html>
<?php
// Close database connection
$conn->close();
?>