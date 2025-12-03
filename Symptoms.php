<?php
// 1. Setup and Error Handling
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../backend/symptoms.php';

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

// 3. NEW LOGIC: Group symptoms by Category
$grouped_symptoms = [];
foreach ($symptoms as $symptom) {
    // If category is empty, put it under "General"
    $cat = !empty($symptom['category']) ? $symptom['category'] : 'General';
    // Format category: Capitalize first letter
    $cat = ucfirst($cat); 
    $grouped_symptoms[$cat][] = $symptom;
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
    
    <style>
        /* Container for a specific Category group */
        .category-section {
            width: 100%;
            margin-bottom: 30px;
            padding: 0 20px;
        }

        /* The Category Header style */
        .category-header {
            font-size: 1.5rem;
            color: #006400; /* Dark Green to match theme */
            border-bottom: 2px solid #e0e0e0;
            margin-bottom: 15px;
            font-weight: bold;
            font-family: Arial, sans-serif;
            text-transform: capitalize;
        }

        /* The grid for buttons */
        .symptom-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        /* Ensuring buttons align well */
        .symptom-btn {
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

    <section id="symptoms-header">
        <div class="symptoms-upper">
            <h1 id="symptoms">Symptoms</h1>
            <p>Enter your symptom here.</p>
            <input type="text" id="search-symptom" onkeyup="filterSymptoms()" placeholder="Search for symptom..." />
        </div>
    </section>

    <section id="symptoms-hero">
        <div class="symptoms-main" style="display: block;"> <?php if (empty($symptoms)): ?>
                <p style="text-align:center;">No symptoms found in the database.</p>
            <?php else: ?>

                <?php foreach ($grouped_symptoms as $category => $symptoms_list): ?>
                    
                    <div class="category-section">
                        <div class="category-header"><?php echo htmlspecialchars($category); ?></div>
                        
                        <div class="symptom-grid">
                            <?php foreach ($symptoms_list as $item): ?>
                                <button 
                                    onclick="goToDefinition(<?php echo $item['id']; ?>)" 
                                    class="symptom-btn" 
                                    data-name="<?php echo htmlspecialchars(strtolower($item['name'])); ?>"
                                    data-category="<?php echo htmlspecialchars(strtolower($category)); ?>">
                                    <?php echo htmlspecialchars($item['name']); ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                <?php endforeach; ?>

                <p id="no-results-msg" style="display:none; text-align:center; margin-top:20px;">No symptoms found matching your search.</p>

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

    <script>
    function goToDefinition(id) {
        window.location.href = `SymptomDefinitions.php?id=${id}`;
    }

    // Updated Filter Script to handle Categories
    function filterSymptoms() {
        const searchInput = document.getElementById("search-symptom").value.toLowerCase();
        const sections = document.querySelectorAll('.category-section');
        let hasGlobalMatch = false;

        sections.forEach(section => {
            const buttons = section.querySelectorAll('.symptom-btn');
            let hasVisibleButtonsInThisSection = false;

            buttons.forEach(button => {
                const name = button.getAttribute("data-name");
                
                // If name matches search
                if (name.includes(searchInput)) {
                    button.style.display = "";
                    hasVisibleButtonsInThisSection = true;
                    hasGlobalMatch = true;
                } else {
                    button.style.display = "none";
                }
            });

            // Hide the Category Header if no buttons under it match the search
            if (hasVisibleButtonsInThisSection) {
                section.style.display = "";
            } else {
                section.style.display = "none";
            }
        });

        // Show/Hide "No Results" message
        const noResultsMsg = document.getElementById('no-results-msg');
        if (noResultsMsg) {
            noResultsMsg.style.display = hasGlobalMatch ? 'none' : 'block';
        }
    }
    </script>
</body>
</html>