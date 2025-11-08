<?php
// faq.php - Frequently Asked Questions
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ | FCMB</title>
    <link rel="stylesheet" href="style_public.css">
    <style>
        .page-content { padding: 50px 0; }
        .page-content h2 { color: var(--fcmb-blue); margin-bottom: 30px; font-size: 2em; }
        .faq-item { margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px dashed #ccc; }
        .faq-item h3 { color: var(--fcmb-yellow); margin-bottom: 8px; font-size: 1.2em; cursor: pointer; }
        .faq-answer { display: block; padding-left: 15px; font-size: 0.95em; color: var(--medium-gray); }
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
        <h2>Frequently Asked Questions</h2>
        
        <div class="faq-item">
            <h3>1. What are FCMB's operating hours?</h3>
            <p class="faq-answer">Our physical branch hours are typically 8:00 AM to 4:00 PM, Monday to Friday. However, our digital banking platforms (mobile app, online banking) are available 24/7.</p>
        </div>
        
        <div class="faq-item">
            <h3>2. How can I open an account with FCMB?</h3>
            <p class="faq-answer">You can easily open an account online via our website or mobile app in minutes, or visit any of our branches nationwide with your valid identification documents.</p>
        </div>

        <div class="faq-item">
            <h3>3. What is Biometric Authentication used for in your branches?</h3>
            <p class="faq-answer">Biometric Authentication (using fingerprints) is used internally by our tellers to securely and quickly verify a customer's identity, especially for high-value or complex transactions, enhancing security and reducing fraud.</p>
        </div>
        
        <div class="faq-item">
            <h3>4. Is my personal and financial data secure with FCMB?</h3>
            <p class="faq-answer">Yes. We use industry-leading encryption (like AES-256 for biometric templates) and security protocols to protect all customer data, ensuring maximum security and compliance.</p>
        </div>
        
        <div class="faq-item">
            <h3>5. How do I report a lost or stolen card?</h3>
            <p class="faq-answer">Immediately call our customer service line at +234 1 279 8800 or use the card blocking feature on our mobile banking application.</p>
        </div>
        
    </section>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 FCMB Plc. All Rights Reserved. Member of NDIC.</p>
        </div>
    </footer>
</body>
</html>