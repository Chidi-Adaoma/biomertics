<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FCMB: First City Monument Bank - Excellence in Banking</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;700;900&display=swap" rel="stylesheet">

    <style>
        /* CSS Reset and Variables */
        :root {
            --fcmb-blue: #174c9f;
            --fcmb-yellow: #ffcc00;
            --text-dark: #1a1a1a;
            --text-light: #ffffff;
            --bg-light: #f9f9f9;
            --bg-accent: #eaf1fa; /* Light blue tint */
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        /* Utility Classes */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 25px;
        }

        .cta-primary {
            display: inline-block;
            background-color: var(--fcmb-blue);
            color: var(--text-light);
            text-decoration: none;
            padding: 14px 30px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 1rem;
            transition: background-color 0.3s, transform 0.2s;
            border: 2px solid var(--fcmb-blue);
        }

        .cta-primary:hover {
            background-color: #123a78;
            transform: translateY(-2px);
        }

        .cta-secondary {
            display: inline-block;
            background-color: transparent;
            color: var(--fcmb-blue);
            text-decoration: none;
            padding: 14px 30px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 1rem;
            border: 2px solid var(--fcmb-blue);
            margin-left: 15px;
            transition: background-color 0.3s;
        }

        .cta-secondary:hover {
            background-color: var(--fcmb-blue);
            color: var(--text-light);
        }

        /* --- Navigation --- */
        .navbar {
            background: var(--text-light);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid #eee;
        }

        .nav-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo img {
            height: 45px;
        }

        .nav-links {
            display: flex;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 500;
            padding: 10px 18px;
            transition: color 0.3s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--fcmb-blue);
        }

        .teller-login-btn {
            background-color: var(--fcmb-yellow) !important;
            color: var(--fcmb-blue) !important;
            padding: 8px 20px !important;
            border-radius: 4px;
            margin-left: 25px;
            font-weight: 700;
        }

        /* --- Hero Section (Split-Screen) --- */
        .hero-banner {
            background-color: var(--bg-accent);
            padding: 80px 0 0; /* Reduced top padding for modern feel */
            overflow: hidden; /* To handle the image overflow */
        }

        .hero-layout {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .hero-text {
            flex: 1;
            padding-right: 50px;
        }

        .hero-text h1 {
            font-size: 4rem;
            color: var(--fcmb-blue);
            line-height: 1.1;
            margin-bottom: 20px;
            font-weight: 900;
        }

        .hero-text p {
            font-size: 1.3rem;
            color: var(--text-dark);
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .hero-image {
            flex: 1;
            text-align: right;
        }

        .hero-image img {
            max-width: 120%; /* Image slightly larger than its container */
            height: auto;
            border-radius: 0 0 0 120px; /* Asymmetrical border-radius */
            box-shadow: -10px 10px 30px rgba(0, 0, 0, 0.1);
        }

        /* --- Statistics Tracker Section (NEW) --- */
        .stats-section {
            background-color: var(--fcmb-yellow);
            padding: 40px 0;
            color: var(--fcmb-blue);
            text-align: center;
        }

        .stat-grid {
            display: flex;
            justify-content: space-around;
            align-items: center;
        }

        .stat-item h3 {
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 5px;
            line-height: 1;
        }

        .stat-item p {
            font-size: 1.1rem;
            font-weight: 500;
        }

        /* --- Product Overview Section --- */
        .products-section {
            padding: 100px 0;
            background-color: var(--text-light);
            text-align: center;
        }

        .products-section h2 {
            font-size: 2.5rem;
            color: var(--text-dark);
            margin-bottom: 20px;
        }

        .products-section > p {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 60px;
        }

        .product-card-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .product-card {
            text-align: left;
            padding: 40px;
            border-radius: 12px;
            border: 1px solid #ddd;
            transition: box-shadow 0.3s;
        }

        .product-card:hover {
            box-shadow: 0 10px 25px rgba(23, 76, 159, 0.1);
            border-color: var(--fcmb-blue);
        }

        .product-card h4 {
            font-size: 1.5rem;
            color: var(--fcmb-blue);
            margin-bottom: 15px;
        }

        .product-card p {
            color: var(--text-dark);
            margin-bottom: 20px;
        }

        .product-card .card-link {
            color: var(--fcmb-blue);
            text-decoration: none;
            font-weight: 700;
        }

        /* --- Footer --- */
        .footer {
            background-color: var(--text-dark);
            color: var(--bg-light);
            padding: 40px 0;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 2fr;
            gap: 40px;
        }

        .footer-col h5 {
            font-size: 1.1rem;
            margin-bottom: 15px;
            color: var(--fcmb-yellow);
        }

        .footer-col a {
            display: block;
            color: #ccc;
            text-decoration: none;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .footer-bottom {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #333;
            text-align: center;
            font-size: 0.85rem;
            color: #aaa;
        }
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
                <a href="faq.php">Help & Support</a>
                <a href="teller.php" class="teller-login-btn">Verify Biometrics </a>
            </div>
        </div>
    </nav>

    <section class="hero-banner" style="padding: 40px 0;">
        <div class="container hero-layout">
            <div class="hero-text">
                <h1>The Future of Your Money is Here.</h1>
                <p>Move beyond traditional banking. FCMB offers integrated, secure, and innovative financial platforms designed for today's dynamic world.</p>
                <div class="cta-group">
                    <a href="enroll.php" class="cta-primary">Open an Account Today</a>
                    <a href="teller.php" class="cta-secondary">Verify Biometrics </a>
                </div>
            </div>
            
            <div class="hero-image">
                <img src="sld.jpeg" alt="A modern banking experience on a smartphone.">
            </div>
        </div>
    </section>

    <section class="stats-section" style="margin-top: 40px;">
        <div class="container stat-grid">
            <div class="stat-item">
                <h3>3.5M+</h3>
                <p>Happy Customers</p>
            </div>
            <div class="stat-item">
                <h3>99.9%</h3>
                <p>Transaction Success Rate</p>
            </div>
            <div class="stat-item">
                <h3>$5B</h3>
                <p>Managed Assets</p>
            </div>
            <div class="stat-item">
                <h3>15+</h3>
                <p>Years of Excellence</p>
            </div>
        </div>
    </section>

    <section class="products-section" >
        <div class="container">
            <h2>Financial Solutions Built Around You</h2>
            <p>Whether you're saving for the future or expanding a global business, we have the tailored product you need.</p>
            
            <div class="product-card-grid" style="margin-top: 40px;">
                
                <div class="product-card">
                    <h4>Personal Savings & Current</h4>
                    <p>Accounts with competitive interest rates and zero hidden fees, optimized for daily use and long-term growth.</p>
                    <a  class="card-link">Learn More &rarr;</a>
                </div>
                
                <div class="product-card">
                    <h4>SME & Business Loans</h4>
                    <p>Fast, flexible financing solutions to help small to medium enterprises scale their operations and seize market opportunities.</p>
                    <a class="card-link">Apply Now &rarr;</a>
                </div>
                
                <div class="product-card">
                    <h4>Investment & Treasury</h4>
                    <p>Expert-led portfolio management, fixed income services, and treasury advice for high-net-worth and corporate clients.</p>
                    <a  class="card-link">Start Investing &rarr;</a>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h5 style="color: var(--text-light);">FCMB Group</h5>
                    <p style="color: #ccc; font-size: 0.9rem;">First City Monument Bank is committed to delivering exceptional financial services globally. Our foundation is built on trust, innovation, and customer success.</p>
                </div>
                <div class="footer-col">
                    <h5>Quick Links</h5>
                    <a href="personal.php">Personal Banking</a>
                    <a href="corporate.php">Corporate Banking</a>
                    <a href="careers.php">Careers</a>
                    <a href="sustainability.php">Sustainability</a>
                </div>
                <div class="footer-col">
                    <h5>Legal</h5>
                    <a href="terms.php">Terms of Service</a>
                    <a href="privacy.php">Privacy Policy</a>
                    <a href="ndic.php">NDIC Protection</a>
                    <a href="sitemap.php">Sitemap</a>
                </div>
                <div class="footer-col">
                    <h5>Contact Us</h5>
                    <p style="color: #ccc; margin-bottom: 8px;">24/7 Customer Care: 0700-329-0000</p>
                    <p style="color: #ccc;">Email: support@fcmb.com</p>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2025 FCMB Plc. All Rights Reserved. First City Monument Bank is a member of NDIC.</p>
            </div>
        </div>
    </footer>

</body>
</html>