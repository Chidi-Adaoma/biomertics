<?php
// about.php - About Us Page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | FCMB</title>
    <link rel="stylesheet" href="style_public.css">
    <style>
        .page-content { padding: 50px 0; }
        .page-content h2 { color: var(--fcmb-blue); margin-bottom: 20px; font-size: 2em; }
        .mission-vision { display: flex; gap: 30px; margin-top: 30px; }
        .mission, .vision { padding: 25px; border-left: 4px solid var(--fcmb-yellow); background-color: var(--light-gray); border-radius: 4px; }
        .mission h3, .vision h3 { color: var(--fcmb-blue); margin-bottom: 10px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container nav-content">
            <div class="logo">
                <img src="logo.jpeg" alt="FCMB Logo">
            </div>
            <div class="nav-links">
                <a href="index.php" class="active">Home</a>
                <a href="about.php">About Us</a>
                <a href="faq.php">FAQ</a>
           
                <a href="teller.php" style="background-color: var(--fcmb-yellow); color: var(--fcmb-blue); margin-left: 30px;">Teller Login</a>
            </div>
        </div>
    </nav>

    <section class="page-content container">
        <h2>About First City Monument Bank (FCMB)</h2>
        <p>FCMB is a leading Nigerian bank, a member of the FCMB Group Plc, and a top-tier financial institution committed to fostering economic growth and wealth creation for individuals and businesses across Nigeria.</p>
        
        <div class="mission-vision">
            <div class="mission">
                <h3>Our Mission</h3>
                <p>To be the premier financial institution in Africa, driven by a passion for excellence and dedication to customer satisfaction.</p>
            </div>
            <div class="vision">
                <h3>Our Vision</h3>
                <p>To be the leading financial service group of African origin.</p>
            </div>
        </div>
        
        <h2 style="margin-top: 40px;">Our Values</h2>
        <ul style="list-style: none; padding: 0;">
            <li style="padding: 10px 0; border-bottom: 1px dashed #ccc;">* <strong style="color: var(--fcmb-yellow);">Professionalism:</strong> We uphold the highest standards of integrity and expertise.</li>
            <li style="padding: 10px 0; border-bottom: 1px dashed #ccc;">* <strong style="color: var(--fcmb-yellow);">Excellence:</strong> We strive for outstanding quality in all we do.</li>
            <li style="padding: 10px 0;">* <strong style="color: var(--fcmb-yellow);">Customer Focus:</strong> Our customers are at the heart of our operations.</li>
        </ul>
    </section>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 FCMB Plc. All Rights Reserved. Member of NDIC.</p>
        </div>
    </footer>
</body>
</html>