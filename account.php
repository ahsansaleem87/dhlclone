<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account - DHL Express</title>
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
            background: #f5f7fa;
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

        /* Main Content */
        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 120px 2rem 4rem 2rem;
        }

        .page-title {
            text-align: center;
            margin-bottom: 3rem;
            color: #1e3a8a;
        }

        /* Account Layout */
        .account-layout {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 3rem;
        }

        /* Sidebar */
        .account-sidebar {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            height: fit-content;
        }

        .account-sidebar h3 {
            color: #1e3a8a;
            margin-bottom: 1.5rem;
            font-size: 1.2rem;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }

        .sidebar-menu a {
            display: block;
            padding: 0.8rem 1rem;
            color: #555;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #1e3a8a;
            color: white;
        }

        /* Main Content Area */
        .account-content {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .content-section {
            margin-bottom: 3rem;
        }

        .content-section:last-child {
            margin-bottom: 0;
        }

        .content-section h3 {
            color: #1e3a8a;
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Profile Section */
        .profile-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .profile-item {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid #1e3a8a;
        }

        .profile-label {
            font-weight: bold;
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .profile-value {
            color: #333;
            font-size: 1.1rem;
        }

        .edit-btn {
            background: #1e3a8a;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background 0.3s ease;
        }

        .edit-btn:hover {
            background: #1e40af;
        }

        /* Shipping History */
        .shipment-item {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            border-left: 4px solid #1e3a8a;
        }

        .shipment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .shipment-number {
            font-weight: bold;
            color: #1e3a8a;
            font-size: 1.1rem;
        }

        .shipment-status {
            background: #e8f5e8;
            color: #2d5a2d;
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .shipment-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .shipment-detail {
            background: white;
            padding: 0.8rem;
            border-radius: 6px;
            text-align: center;
        }

        .shipment-detail-label {
            font-size: 0.8rem;
            color: #666;
            margin-bottom: 0.3rem;
        }

        .shipment-detail-value {
            font-weight: bold;
            color: #333;
        }

        .track-btn {
            background: #007bff;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s ease;
        }

        .track-btn:hover {
            background: #0056b3;
        }

        /* Account Settings */
        .settings-form {
            max-width: 600px;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #555;
            font-size: 0.9rem;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        select {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
            background: #fafbfc;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="tel"]:focus,
        select:focus {
            outline: none;
            border-color: #1e3a8a;
            background: white;
        }

        .save-btn {
            background: #1e3a8a;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .save-btn:hover {
            background: #1e40af;
            transform: translateY(-2px);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
            
            .main-content {
                padding: 100px 1rem 2rem 1rem;
            }
            
            .account-layout {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .account-sidebar,
            .account-content {
                padding: 2rem 1rem;
            }
            
            .profile-info {
                grid-template-columns: 1fr;
            }
            
            .shipment-details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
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

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
    <main class="main-content">
        <h1 class="page-title">My Account</h1>
        
        <div class="account-layout">
            <!-- Sidebar Navigation -->
            <div class="account-sidebar">
                <h3>Account Menu</h3>
                <ul class="sidebar-menu">
                    <li><a href="#profile" class="active" onclick="showSection('profile')">👤 Profile</a></li>
                    <li><a href="#history" onclick="showSection('history')">📦 Shipping History</a></li>
                    <li><a href="#settings" onclick="showSection('settings')">⚙️ Account Settings</a></li>
                    <li><a href="#billing" onclick="showSection('billing')">💳 Billing & Payment</a></li>
                    <li><a href="#support" onclick="showSection('support')">🆘 Support</a></li>
                </ul>
            </div>

            <!-- Main Content Area -->
            <div class="account-content">
                <!-- Profile Section -->
                <div id="profile" class="content-section">
                    <h3>👤 Profile Information</h3>
                    <div class="profile-info">
                        <div class="profile-item">
                            <div class="profile-label">Full Name</div>
                            <div class="profile-value">John Doe</div>
                        </div>
                        <div class="profile-item">
                            <div class="profile-label">Email Address</div>
                            <div class="profile-value">john.doe@example.com</div>
                        </div>
                        <div class="profile-item">
                            <div class="profile-label">Phone Number</div>
                            <div class="profile-value">+1 (555) 123-4567</div>
                        </div>
                        <div class="profile-item">
                            <div class="profile-label">Account Type</div>
                            <div class="profile-value">Business Account</div>
                        </div>
                        <div class="profile-item">
                            <div class="profile-label">Member Since</div>
                            <div class="profile-value">January 2023</div>
                        </div>
                        <div class="profile-item">
                            <div class="profile-label">Account Status</div>
                            <div class="profile-value">Active</div>
                        </div>
                    </div>
                    <button class="edit-btn" style="margin-top: 1rem;">Edit Profile</button>
                </div>

                <!-- Shipping History Section -->
                <div id="history" class="content-section" style="display: none;">
                    <h3>📦 Shipping History</h3>
                    <?php
                    // Simulate shipping history data
                    $shipments = [
                        [
                            'tracking_number' => 'DHL2024120112345678',
                            'status' => 'Delivered',
                            'service' => 'DHL Express Worldwide',
                            'origin' => 'New York, NY',
                            'destination' => 'London, UK',
                            'date' => '2024-12-01',
                            'weight' => '2.5 kg'
                        ],
                        [
                            'tracking_number' => 'DHL2024112512345678',
                            'status' => 'In Transit',
                            'service' => 'DHL Express Economy',
                            'origin' => 'New York, NY',
                            'destination' => 'Tokyo, Japan',
                            'date' => '2024-11-25',
                            'weight' => '1.8 kg'
                        ],
                        [
                            'tracking_number' => 'DHL2024112012345678',
                            'status' => 'Delivered',
                            'service' => 'DHL Express Saver',
                            'origin' => 'New York, NY',
                            'destination' => 'Toronto, Canada',
                            'date' => '2024-11-20',
                            'weight' => '3.2 kg'
                        ]
                    ];

                    foreach ($shipments as $shipment) {
                        echo '<div class="shipment-item">';
                        echo '<div class="shipment-header">';
                        echo '<div class="shipment-number">' . htmlspecialchars($shipment['tracking_number']) . '</div>';
                        echo '<div class="shipment-status">' . htmlspecialchars($shipment['status']) . '</div>';
                        echo '</div>';
                        echo '<div class="shipment-details">';
                        echo '<div class="shipment-detail">';
                        echo '<div class="shipment-detail-label">Service</div>';
                        echo '<div class="shipment-detail-value">' . htmlspecialchars($shipment['service']) . '</div>';
                        echo '</div>';
                        echo '<div class="shipment-detail">';
                        echo '<div class="shipment-detail-label">Origin</div>';
                        echo '<div class="shipment-detail-value">' . htmlspecialchars($shipment['origin']) . '</div>';
                        echo '</div>';
                        echo '<div class="shipment-detail">';
                        echo '<div class="shipment-detail-label">Destination</div>';
                        echo '<div class="shipment-detail-value">' . htmlspecialchars($shipment['destination']) . '</div>';
                        echo '</div>';
                        echo '<div class="shipment-detail">';
                        echo '<div class="shipment-detail-label">Date</div>';
                        echo '<div class="shipment-detail-value">' . htmlspecialchars($shipment['date']) . '</div>';
                        echo '</div>';
                        echo '<div class="shipment-detail">';
                        echo '<div class="shipment-detail-label">Weight</div>';
                        echo '<div class="shipment-detail-value">' . htmlspecialchars($shipment['weight']) . '</div>';
                        echo '</div>';
                        echo '</div>';
                        echo '<a href="tracking.php?tracking=' . urlencode($shipment['tracking_number']) . '" class="track-btn">Track Package</a>';
                        echo '</div>';
                    }
                    ?>
                </div>

                <!-- Account Settings Section -->
                <div id="settings" class="content-section" style="display: none;">
                    <h3>⚙️ Account Settings</h3>
                    <form class="settings-form">
                        <div class="form-group">
                            <label for="notification_email">Notification Email</label>
                            <input type="email" id="notification_email" name="notification_email" 
                                   value="john.doe@example.com">
                        </div>
                        <div class="form-group">
                            <label for="language">Language Preference</label>
                            <select id="language" name="language">
                                <option value="en">English</option>
                                <option value="es">Spanish</option>
                                <option value="fr">French</option>
                                <option value="de">German</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="timezone">Timezone</label>
                            <select id="timezone" name="timezone">
                                <option value="EST">Eastern Standard Time</option>
                                <option value="CST">Central Standard Time</option>
                                <option value="MST">Mountain Standard Time</option>
                                <option value="PST">Pacific Standard Time</option>
                            </select>
                        </div>
                        <button type="submit" class="save-btn">Save Changes</button>
                    </form>
                </div>

                <!-- Billing Section -->
                <div id="billing" class="content-section" style="display: none;">
                    <h3>💳 Billing & Payment</h3>
                    <p>Billing information and payment methods will be displayed here.</p>
                    <p>This section would include:</p>
                    <ul style="margin-left: 2rem; margin-top: 1rem;">
                        <li>Payment methods</li>
                        <li>Billing history</li>
                        <li>Invoices</li>
                        <li>Account balance</li>
                    </ul>
                </div>

                <!-- Support Section -->
                <div id="support" class="content-section" style="display: none;">
                    <h3>🆘 Support & Help</h3>
                    <p>Need help? Contact our support team:</p>
                    <div style="margin-top: 1rem;">
                        <p><strong>Phone:</strong> 1-800-DHL-HELP</p>
                        <p><strong>Email:</strong> support@dhl.com</p>
                        <p><strong>Live Chat:</strong> Available 24/7</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Tab functionality
        function showSection(sectionId) {
            // Hide all sections
            const sections = document.querySelectorAll('.content-section');
            sections.forEach(section => {
                section.style.display = 'none';
            });
            
            // Show selected section
            document.getElementById(sectionId).style.display = 'block';
            
            // Update active menu item
            const menuItems = document.querySelectorAll('.sidebar-menu a');
            menuItems.forEach(item => {
                item.classList.remove('active');
            });
            
            event.target.classList.add('active');
        }

        // Form submission
        document.querySelector('.settings-form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Settings saved successfully!');
        });
    </script>
</body>
</html>
