<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DHL Express - Global Shipping Solutions</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        /* Header Styles */
        .header {
            background: linear-gradient(135deg, #1e3a8a 0%, #1f2937 100%);
            color: white;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo {
            font-size: 2rem;
            font-weight: bold;
            text-decoration: none;
            color: white;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.3s ease;
        }

        .nav-menu a:hover {
            opacity: 0.8;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                        url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 600"><rect width="1200" height="600" fill="%23f0f0f0"/><text x="600" y="300" font-family="Arial" font-size="48" text-anchor="middle" fill="%23d4145a">DHL Express</text></svg>');
            background-size: cover;
            background-position: center;
            height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 80px;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero-content p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            max-width: 600px;
        }

        .cta-button {
            display: inline-block;
            background: #1e3a8a;
            color: white;
            padding: 1rem 2rem;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .cta-button:hover {
            background: #1e40af;
            transform: translateY(-2px);
        }

        /* Main Content */
        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 2rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 4rem 0;
        }

        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            font-size: 3rem;
            color: #1e3a8a;
            margin-bottom: 1rem;
        }

        .feature-card h3 {
            margin-bottom: 1rem;
            color: #333;
        }

        .feature-card p {
            color: #666;
            line-height: 1.6;
        }

        /* Quick Actions */
        .quick-actions {
            background: #f8f9fa;
            padding: 3rem 0;
            margin: 4rem 0;
        }

        .quick-actions .main-content {
            padding: 0 2rem;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .action-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .action-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }

        .action-card h3 {
            color: #1e3a8a;
            margin-bottom: 1rem;
        }

        .action-button {
            display: inline-block;
            background: #1e3a8a;
            color: white;
            padding: 0.8rem 1.5rem;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 1rem;
            transition: background 0.3s ease;
        }

        .action-button:hover {
            background: #1e40af;
        }

        /* Footer */
        .footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 2rem 0;
            margin-top: 4rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
            
            .hero-content h1 {
                font-size: 2.5rem;
            }
            
            .main-content {
                padding: 2rem 1rem;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<?php
session_start();
?>
    <header class="header">
        <nav class="nav-container">
            <a href="index.php" class="logo">DHL Express</a>
            <ul class="nav-menu">
                <li><a href="tracking.php">Track Package</a></li>
                <li><a href="calculator.php">Rate Calculator</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="shipping.php">Ship Now</a></li>
                    <li><a href="account.php">My Account</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
                <li><a href="dhl_close_form.php">Close Account</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-content">
            <h1>Delivering Excellence Worldwide</h1>
            <p>Fast, reliable international shipping and logistics solutions for businesses and individuals. Track packages, calculate rates, and manage your shipments with ease.</p>
            <a href="shipping.php" class="cta-button">Ship Now</a>
        </div>
    </section>

    <main class="main-content">
        <h2 style="text-align: center; margin-bottom: 3rem; color: #1e3a8a;">Our Services</h2>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">📦</div>
                <h3>Express Shipping</h3>
                <p>Fastest delivery times for urgent shipments worldwide with real-time tracking and guaranteed delivery.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">🌍</div>
                <h3>Global Coverage</h3>
                <p>Ship to over 220 countries and territories with our extensive international network and local expertise.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">📱</div>
                <h3>Digital Solutions</h3>
                <p>Manage shipments online, track packages in real-time, and access detailed analytics through our platform.</p>
            </div>
        </div>
    </main>

    <section class="quick-actions">
        <div class="main-content">
            <h2 style="text-align: center; margin-bottom: 3rem; color: #1e3a8a;">Quick Actions</h2>
            
            <div class="actions-grid">
                <div class="action-card">
                    <h3>Track Package</h3>
                    <p>Enter your tracking number to get real-time updates on your shipment's location and delivery status.</p>
                    <a href="tracking.php" class="action-button">Track Now</a>
                </div>
                
                <div class="action-card">
                    <h3>Calculate Rates</h3>
                    <p>Get instant shipping quotes for your packages based on weight, dimensions, and destination.</p>
                    <a href="calculator.php" class="action-button">Calculate</a>
                </div>
                
                <div class="action-card">
                    <h3>Create Shipment</h3>
                    <p>Schedule a pickup or create a new shipment with our easy-to-use online form.</p>
                    <a href="shipping.php" class="action-button">Ship Now</a>
                </div>
                
                <div class="action-card">
                    <h3>Account Management</h3>
                    <p>Access your shipping history, manage preferences, and update account information.</p>
                    <a href="account.php" class="action-button">Manage</a>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <p>&copy; 2024 DHL Express Clone. This is a demonstration project for educational purposes.</p>
    </footer>
</body>
</html>
