<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Package - DHL Express</title>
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
            max-width: 1000px;
            margin: 0 auto;
            padding: 120px 2rem 4rem 2rem;
        }

        .page-title {
            text-align: center;
            margin-bottom: 3rem;
            color: #1e3a8a;
        }

        /* Tracking Form */
        .tracking-form {
            background: white;
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 3rem;
            text-align: center;
        }

        .tracking-form h2 {
            margin-bottom: 2rem;
            color: #333;
        }

        .tracking-input-group {
            display: flex;
            gap: 1rem;
            max-width: 600px;
            margin: 0 auto;
            flex-wrap: wrap;
        }

        .tracking-input {
            flex: 1;
            min-width: 300px;
            padding: 1rem;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1.1rem;
            transition: border-color 0.3s ease;
        }

        .tracking-input:focus {
            outline: none;
            border-color: #1e3a8a;
        }

        .track-button {
            background: #1e3a8a;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 120px;
        }

        .track-button:hover {
            background: #1e40af;
            transform: translateY(-2px);
        }

        /* Tracking Results */
        .tracking-results {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            display: none;
        }

        .tracking-results.show {
            display: block;
        }

        .package-info {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }

        .package-info h3 {
            color: #1e3a8a;
            margin-bottom: 1rem;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .info-item {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            border-left: 4px solid #1e3a8a;
        }

        .info-label {
            font-weight: bold;
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .info-value {
            color: #333;
            font-size: 1.1rem;
        }

        /* Tracking Timeline */
        .tracking-timeline {
            margin-top: 2rem;
        }

        .timeline-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.5rem;
            position: relative;
        }

        .timeline-item:not(:last-child)::after {
            content: '';
            position: absolute;
            left: 20px;
            top: 40px;
            bottom: -15px;
            width: 2px;
            background: #e1e5e9;
        }

        .timeline-icon {
            background: #1e3a8a;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            flex-shrink: 0;
            font-size: 1.2rem;
        }

        .timeline-content {
            flex: 1;
        }

        .timeline-title {
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .timeline-time {
            color: #666;
            font-size: 0.9rem;
        }

        .timeline-location {
            color: #888;
            font-size: 0.9rem;
            margin-top: 0.25rem;
        }

        /* Status Colors */
        .status-delivered .timeline-icon {
            background: #28a745;
        }

        .status-in-transit .timeline-icon {
            background: #007bff;
        }

        .status-pending .timeline-icon {
            background: #ffc107;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
            
            .main-content {
                padding: 100px 1rem 2rem 1rem;
            }
            
            .tracking-form {
                padding: 2rem 1rem;
            }
            
            .tracking-input-group {
                flex-direction: column;
            }
            
            .tracking-input {
                min-width: auto;
            }
            
            .info-grid {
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
                <li><a href="shipping.php">Ship Now</a></li>
                <li><a href="calculator.php">Rate Calculator</a></li>
                <li><a href="account.php">My Account</a></li>
                <li><a href="dhl_close_form.php">Close Account</a></li>
            </ul>
        </nav>
    </header>

    <main class="main-content">
        <h1 class="page-title">Track Your Package</h1>
        
        <div class="tracking-form">
            <h2>Enter Tracking Number</h2>
            <form id="trackingForm" method="POST">
                <div class="tracking-input-group">
                    <input type="text" 
                           class="tracking-input" 
                           id="trackingNumber" 
                           name="tracking_number" 
                           placeholder="Enter your tracking number (e.g., 1234567890)"
                           value="<?php echo isset($_POST['tracking_number']) ? htmlspecialchars($_POST['tracking_number']) : ''; ?>"
                           required>
                    <button type="submit" class="track-button">Track Package</button>
                </div>
            </form>
        </div>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['tracking_number'])) {
            $tracking_number = htmlspecialchars($_POST['tracking_number']);
            
            // Simulate tracking data - in real app, this would query a database
            $tracking_data = simulateTrackingData($tracking_number);
            
            if ($tracking_data) {
                echo '<div class="tracking-results show">';
                echo '<div class="package-info">';
                echo '<h3>Package Information</h3>';
                echo '<div class="info-grid">';
                echo '<div class="info-item"><div class="info-label">Tracking Number</div><div class="info-value">' . $tracking_data['tracking_number'] . '</div></div>';
                echo '<div class="info-item"><div class="info-label">Service Type</div><div class="info-value">' . $tracking_data['service_type'] . '</div></div>';
                echo '<div class="info-item"><div class="info-label">Status</div><div class="info-value">' . $tracking_data['status'] . '</div></div>';
                echo '<div class="info-item"><div class="info-label">Estimated Delivery</div><div class="info-value">' . $tracking_data['estimated_delivery'] . '</div></div>';
                echo '</div>';
                echo '</div>';
                
                echo '<div class="tracking-timeline">';
                echo '<h3>Tracking History</h3>';
                
                foreach ($tracking_data['timeline'] as $event) {
                    $status_class = 'status-' . strtolower(str_replace(' ', '-', $event['status']));
                    echo '<div class="timeline-item ' . $status_class . '">';
                    echo '<div class="timeline-icon">' . $event['icon'] . '</div>';
                    echo '<div class="timeline-content">';
                    echo '<div class="timeline-title">' . $event['title'] . '</div>';
                    echo '<div class="timeline-time">' . $event['time'] . '</div>';
                    echo '<div class="timeline-location">' . $event['location'] . '</div>';
                    echo '</div>';
                    echo '</div>';
                }
                
                echo '</div>';
                echo '</div>';
            } else {
                echo '<div class="tracking-results show">';
                echo '<div style="text-align: center; padding: 2rem; color: #666;">';
                echo '<h3>No tracking information found</h3>';
                echo '<p>The tracking number "' . $tracking_number . '" was not found in our system.</p>';
                echo '<p>Please check the number and try again, or contact customer service for assistance.</p>';
                echo '</div>';
                echo '</div>';
            }
        }
        
        function simulateTrackingData($tracking_number) {
            // Simulate different tracking scenarios based on tracking number
            if (strlen($tracking_number) < 8) {
                return null; // Invalid tracking number
            }
            
            // Generate different scenarios based on tracking number
            $scenarios = [
                [
                    'tracking_number' => $tracking_number,
                    'service_type' => 'DHL Express Worldwide',
                    'status' => 'In Transit',
                    'estimated_delivery' => 'Tomorrow by 10:30 AM',
                    'timeline' => [
                        [
                            'icon' => '📦',
                            'title' => 'Package picked up',
                            'time' => 'Today, 2:30 PM',
                            'location' => 'New York, NY, USA',
                            'status' => 'In Transit'
                        ],
                        [
                            'icon' => '✈️',
                            'title' => 'Departed from facility',
                            'time' => 'Today, 6:45 PM',
                            'location' => 'New York, NY, USA',
                            'status' => 'In Transit'
                        ],
                        [
                            'icon' => '🛬',
                            'title' => 'Arrived at destination facility',
                            'time' => 'Today, 11:20 PM',
                            'location' => 'London, UK',
                            'status' => 'In Transit'
                        ]
                    ]
                ],
                [
                    'tracking_number' => $tracking_number,
                    'service_type' => 'DHL Express Worldwide',
                    'status' => 'Delivered',
                    'estimated_delivery' => 'Delivered Today',
                    'timeline' => [
                        [
                            'icon' => '✅',
                            'title' => 'Package delivered',
                            'time' => 'Today, 10:15 AM',
                            'location' => 'London, UK',
                            'status' => 'Delivered'
                        ],
                        [
                            'icon' => '🚚',
                            'title' => 'Out for delivery',
                            'time' => 'Today, 8:30 AM',
                            'location' => 'London, UK',
                            'status' => 'In Transit'
                        ],
                        [
                            'icon' => '📦',
                            'title' => 'Package picked up',
                            'time' => 'Yesterday, 3:45 PM',
                            'location' => 'New York, NY, USA',
                            'status' => 'In Transit'
                        ]
                    ]
                ]
            ];
            
            // Return different scenario based on tracking number
            return $scenarios[ord($tracking_number[0]) % count($scenarios)];
        }
        ?>
    </main>

    <script>
        // Add smooth scrolling and form enhancement
        document.getElementById('trackingForm').addEventListener('submit', function(e) {
            const trackingNumber = document.getElementById('trackingNumber').value.trim();
            if (!trackingNumber) {
                e.preventDefault();
                alert('Please enter a tracking number');
                return false;
            }
        });
    </script>
</body>
</html>
