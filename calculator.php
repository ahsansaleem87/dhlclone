<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rate Calculator - DHL Express</title>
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

        /* Calculator Form */
        .calculator-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .calculator-form {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .calculator-form h2 {
            margin-bottom: 2rem;
            color: #333;
            text-align: center;
        }

        .form-section {
            margin-bottom: 2rem;
        }

        .form-section h3 {
            color: #1e3a8a;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #555;
            font-size: 0.9rem;
        }

        input[type="text"],
        input[type="number"],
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
        input[type="number"]:focus,
        select:focus {
            outline: none;
            border-color: #1e3a8a;
            background: white;
        }

        .calculate-btn {
            background: #1e3a8a;
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 1rem;
        }

        .calculate-btn:hover {
            background: #1e40af;
            transform: translateY(-2px);
        }

        /* Results Section */
        .results-section {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            height: fit-content;
        }

        .results-section h2 {
            margin-bottom: 2rem;
            color: #333;
            text-align: center;
        }

        .no-results {
            text-align: center;
            color: #666;
            padding: 2rem;
        }

        .rate-option {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            border-left: 4px solid #1e3a8a;
            transition: transform 0.3s ease;
        }

        .rate-option:hover {
            transform: translateY(-2px);
        }

        .rate-option h3 {
            color: #1e3a8a;
            margin-bottom: 0.5rem;
        }

        .rate-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin: 1rem 0;
        }

        .rate-detail {
            background: white;
            padding: 0.8rem;
            border-radius: 6px;
            text-align: center;
        }

        .rate-detail-label {
            font-size: 0.8rem;
            color: #666;
            margin-bottom: 0.3rem;
        }

        .rate-detail-value {
            font-weight: bold;
            color: #333;
        }

        .delivery-time {
            background: #e8f5e8;
            color: #2d5a2d;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            text-align: center;
            margin-top: 1rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
            
            .main-content {
                padding: 100px 1rem 2rem 1rem;
            }
            
            .calculator-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            
            .calculator-form,
            .results-section {
                padding: 2rem 1rem;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .rate-details {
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
        <h1 class="page-title">Shipping Rate Calculator</h1>
        
        <div class="calculator-container">
            <div class="calculator-form">
                <h2>Calculate Shipping Rates</h2>
                <form method="POST" action="">
                    <div class="form-section">
                        <h3>Origin & Destination</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="origin_country">Origin Country</label>
                                <select id="origin_country" name="origin_country" required>
                                    <option value="">Select country</option>
                                    <option value="US" <?php echo (isset($_POST['origin_country']) && $_POST['origin_country'] === 'US') ? 'selected' : ''; ?>>United States</option>
                                    <option value="CA" <?php echo (isset($_POST['origin_country']) && $_POST['origin_country'] === 'CA') ? 'selected' : ''; ?>>Canada</option>
                                    <option value="GB" <?php echo (isset($_POST['origin_country']) && $_POST['origin_country'] === 'GB') ? 'selected' : ''; ?>>United Kingdom</option>
                                    <option value="DE" <?php echo (isset($_POST['origin_country']) && $_POST['origin_country'] === 'DE') ? 'selected' : ''; ?>>Germany</option>
                                    <option value="FR" <?php echo (isset($_POST['origin_country']) && $_POST['origin_country'] === 'FR') ? 'selected' : ''; ?>>France</option>
                                    <option value="AU" <?php echo (isset($_POST['origin_country']) && $_POST['origin_country'] === 'AU') ? 'selected' : ''; ?>>Australia</option>
                                    <option value="JP" <?php echo (isset($_POST['origin_country']) && $_POST['origin_country'] === 'JP') ? 'selected' : ''; ?>>Japan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="destination_country">Destination Country</label>
                                <select id="destination_country" name="destination_country" required>
                                    <option value="">Select country</option>
                                    <option value="US" <?php echo (isset($_POST['destination_country']) && $_POST['destination_country'] === 'US') ? 'selected' : ''; ?>>United States</option>
                                    <option value="CA" <?php echo (isset($_POST['destination_country']) && $_POST['destination_country'] === 'CA') ? 'selected' : ''; ?>>Canada</option>
                                    <option value="GB" <?php echo (isset($_POST['destination_country']) && $_POST['destination_country'] === 'GB') ? 'selected' : ''; ?>>United Kingdom</option>
                                    <option value="DE" <?php echo (isset($_POST['destination_country']) && $_POST['destination_country'] === 'DE') ? 'selected' : ''; ?>>Germany</option>
                                    <option value="FR" <?php echo (isset($_POST['destination_country']) && $_POST['destination_country'] === 'FR') ? 'selected' : ''; ?>>France</option>
                                    <option value="AU" <?php echo (isset($_POST['destination_country']) && $_POST['destination_country'] === 'AU') ? 'selected' : ''; ?>>Australia</option>
                                    <option value="JP" <?php echo (isset($_POST['destination_country']) && $_POST['destination_country'] === 'JP') ? 'selected' : ''; ?>>Japan</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>Package Details</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="weight">Weight (kg)</label>
                                <input type="number" id="weight" name="weight" step="0.1" min="0.1" max="1000" 
                                       value="<?php echo isset($_POST['weight']) ? htmlspecialchars($_POST['weight']) : ''; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="length">Length (cm)</label>
                                <input type="number" id="length" name="length" step="0.1" min="1" max="300" 
                                       value="<?php echo isset($_POST['length']) ? htmlspecialchars($_POST['length']) : ''; ?>" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="width">Width (cm)</label>
                                <input type="number" id="width" name="width" step="0.1" min="1" max="300" 
                                       value="<?php echo isset($_POST['width']) ? htmlspecialchars($_POST['width']) : ''; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="height">Height (cm)</label>
                                <input type="number" id="height" name="height" step="0.1" min="1" max="300" 
                                       value="<?php echo isset($_POST['height']) ? htmlspecialchars($_POST['height']) : ''; ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>Service Options</h3>
                        <div class="form-group">
                            <label for="service_type">Service Type</label>
                            <select id="service_type" name="service_type">
                                <option value="all" <?php echo (isset($_POST['service_type']) && $_POST['service_type'] === 'all') ? 'selected' : ''; ?>>All Available Services</option>
                                <option value="express" <?php echo (isset($_POST['service_type']) && $_POST['service_type'] === 'express') ? 'selected' : ''; ?>>Express Only</option>
                                <option value="economy" <?php echo (isset($_POST['service_type']) && $_POST['service_type'] === 'economy') ? 'selected' : ''; ?>>Economy Only</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="calculate-btn">Calculate Rates</button>
                </form>
            </div>

            <div class="results-section">
                <h2>Shipping Rates</h2>
                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $origin_country = $_POST['origin_country'] ?? '';
                    $destination_country = $_POST['destination_country'] ?? '';
                    $weight = floatval($_POST['weight'] ?? 0);
                    $length = floatval($_POST['length'] ?? 0);
                    $width = floatval($_POST['width'] ?? 0);
                    $height = floatval($_POST['height'] ?? 0);
                    $service_type = $_POST['service_type'] ?? 'all';
                    
                    if ($origin_country && $destination_country && $weight > 0 && $length > 0 && $width > 0 && $height > 0) {
                        $rates = calculateShippingRates($origin_country, $destination_country, $weight, $length, $width, $height, $service_type);
                        
                        if (!empty($rates)) {
                            foreach ($rates as $rate) {
                                echo '<div class="rate-option">';
                                echo '<h3>' . htmlspecialchars($rate['service']) . '</h3>';
                                echo '<div class="rate-details">';
                                echo '<div class="rate-detail">';
                                echo '<div class="rate-detail-label">Price</div>';
                                echo '<div class="rate-detail-value">$' . number_format($rate['price'], 2) . '</div>';
                                echo '</div>';
                                echo '<div class="rate-detail">';
                                echo '<div class="rate-detail-label">Weight</div>';
                                echo '<div class="rate-detail-value">' . $rate['weight'] . ' kg</div>';
                                echo '</div>';
                                echo '</div>';
                                echo '<div class="delivery-time">' . htmlspecialchars($rate['delivery_time']) . '</div>';
                                echo '</div>';
                            }
                        } else {
                            echo '<div class="no-results">';
                            echo '<p>No rates available for the selected criteria.</p>';
                            echo '<p>Please try different options or contact customer service.</p>';
                            echo '</div>';
                        }
                    } else {
                        echo '<div class="no-results">';
                        echo '<p>Please fill in all required fields to calculate shipping rates.</p>';
                        echo '</div>';
                    }
                } else {
                    echo '<div class="no-results">';
                    echo '<p>Enter your shipment details to get instant shipping quotes.</p>';
                    echo '<p>Our calculator will show you all available service options with pricing and delivery times.</p>';
                    echo '</div>';
                }
                
                function calculateShippingRates($origin, $dest, $weight, $length, $width, $height, $service_type) {
                    // Calculate volume weight
                    $volume_weight = ($length * $width * $height) / 5000; // DHL formula
                    $chargeable_weight = max($weight, $volume_weight);
                    
                    // Base rates (simplified - in real app, this would query a rate database)
                    $base_rates = [
                        'DHL Express Worldwide' => [
                            'base_price' => 45.00,
                            'per_kg' => 12.50,
                            'delivery_time' => '1-3 business days'
                        ],
                        'DHL Express Economy' => [
                            'base_price' => 35.00,
                            'per_kg' => 10.00,
                            'delivery_time' => '3-5 business days'
                        ],
                        'DHL Express Saver' => [
                            'base_price' => 40.00,
                            'per_kg' => 11.50,
                            'delivery_time' => '2-4 business days'
                        ]
                    ];
                    
                    // Distance multiplier based on origin/destination
                    $distance_multiplier = getDistanceMultiplier($origin, $dest);
                    
                    $rates = [];
                    foreach ($base_rates as $service => $details) {
                        // Filter by service type if specified
                        if ($service_type !== 'all') {
                            if ($service_type === 'express' && strpos($service, 'Economy') !== false) {
                                continue;
                            }
                            if ($service_type === 'economy' && strpos($service, 'Economy') === false) {
                                continue;
                            }
                        }
                        
                        $price = $details['base_price'] + ($chargeable_weight * $details['per_kg']);
                        $price *= $distance_multiplier;
                        
                        $rates[] = [
                            'service' => $service,
                            'price' => $price,
                            'weight' => $chargeable_weight,
                            'delivery_time' => $details['delivery_time']
                        ];
                    }
                    
                    // Sort by price
                    usort($rates, function($a, $b) {
                        return $a['price'] <=> $b['price'];
                    });
                    
                    return $rates;
                }
                
                function getDistanceMultiplier($origin, $dest) {
                    // Simplified distance calculation - in real app, this would use actual coordinates
                    $same_continent = [
                        'US' => ['US', 'CA'],
                        'CA' => ['US', 'CA'],
                        'GB' => ['GB', 'DE', 'FR'],
                        'DE' => ['GB', 'DE', 'FR'],
                        'FR' => ['GB', 'DE', 'FR'],
                        'AU' => ['AU'],
                        'JP' => ['JP']
                    ];
                    
                    if (isset($same_continent[$origin]) && in_array($dest, $same_continent[$origin])) {
                        return 1.0; // Same continent
                    } elseif (($origin === 'US' || $origin === 'CA') && ($dest === 'US' || $dest === 'CA')) {
                        return 1.0; // Same country
                    } else {
                        return 1.8; // International
                    }
                }
                ?>
            </div>
        </div>
    </main>

    <script>
        // Form validation and enhancement
        document.querySelector('form').addEventListener('submit', function(e) {
            const weight = parseFloat(document.getElementById('weight').value);
            const length = parseFloat(document.getElementById('length').value);
            const width = parseFloat(document.getElementById('width').value);
            const height = parseFloat(document.getElementById('height').value);
            
            if (weight <= 0 || length <= 0 || width <= 0 || height <= 0) {
                e.preventDefault();
                alert('Please enter valid dimensions and weight (greater than 0)');
                return false;
            }
            
            if (weight > 1000) {
                e.preventDefault();
                alert('Weight cannot exceed 1000 kg');
                return false;
            }
            
            if (length > 300 || width > 300 || height > 300) {
                e.preventDefault();
                alert('Dimensions cannot exceed 300 cm');
                return false;
            }
        });
    </script>
</body>
</html>
