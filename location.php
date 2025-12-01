<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact & Location - BotiGuide</title>
    <link rel="icon" type="image/png" href="../PHOTOS/B4.png">
    <link rel="stylesheet" href="../CSS/location.css">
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

    <div class="container">
        <div class="location-card">
            <h2>📍 Visit Us</h2>
            <p>
                We are located at <strong>Ospital ng Cabuyao</strong>. <br>
                Address: 74GG+6F9, Barangay Tres, Cabuyao, Laguna.
            </p>

            <div class="map-responsive">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3866.425313936933!2d121.12365831139454!3d14.286780985994248!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397d89a6c89d75f%3A0xbf01cec65833456f!2sOspital%20ng%20Cabuyao!5e0!3m2!1sen!2sph!4v1701445000000!5m2!1sen!2sph" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            <div class="btn-container">
                <a href="https://www.google.com/maps/dir/?api=1&destination=Ospital+ng+Cabuyao,+Laguna&travelmode=driving" 
                   target="_blank" 
                   class="directions-btn">
                    🚗 Get Directions to Hospital
                </a>
            </div>
        </div>

        <a href="index.php" class="back-link">← Back to Home</a>
    </div>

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