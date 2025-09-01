<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Shipment - DHL Express</title>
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

        /* Shipping Form */
        .shipping-form {
            background: white;
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 3rem;
        }

        .form-section {
            margin-bottom: 3rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #e1e5e9;
        }

        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .form-section h3 {
            color: #1e3a8a;
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group.three-columns {
            grid-column: 1 / -1;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 1rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #555;
            font-size: 0.9rem;
        }

        .required {
            color: #1e3a8a;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="number"],
        select,
        textarea {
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
        input[type="number"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #1e3a8a;
            background: white;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .checkbox-group input[type="checkbox"] {
            width: auto;
            margin: 0;
        }

        .submit-btn {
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

        .submit-btn:hover {
            background: #1e40af;
            transform: translateY(-2px);
        }

        /* Success Message */
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            border: 1px solid #c3e6cb;
            text-align: center;
        }

        .success-message h3 {
            color: #155724;
            margin-bottom: 0.5rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
            
            .main-content {
                padding: 100px 1rem 2rem 1rem;
            }
            
            .shipping-form {
                padding: 2rem 1rem;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .form-group.three-columns {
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
        <h1 class="page-title">Create New Shipment</h1>
        
        <?php
        $success_message = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Basic validation
            $required_fields = [
                'sender_name', 'sender_email', 'sender_phone', 'sender_address', 'sender_city', 'sender_country',
                'recipient_name', 'recipient_email', 'recipient_phone', 'recipient_address', 'recipient_city', 'recipient_country',
                'package_weight', 'package_length', 'package_width', 'package_height', 'service_type'
            ];
            
            $missing_fields = [];
            foreach ($required_fields as $field) {
                if (empty($_POST[$field])) {
                    $missing_fields[] = $field;
                }
            }
            
            if (empty($missing_fields)) {
                // Process the shipment
                $shipment_data = [
                    'sender' => [
                        'name' => htmlspecialchars($_POST['sender_name']),
                        'email' => htmlspecialchars($_POST['sender_email']),
                        'phone' => htmlspecialchars($_POST['sender_phone']),
                        'address' => htmlspecialchars($_POST['sender_address']),
                        'city' => htmlspecialchars($_POST['sender_city']),
                        'country' => htmlspecialchars($_POST['sender_country']),
                        'postal_code' => htmlspecialchars($_POST['sender_postal_code'] ?? '')
                    ],
                    'recipient' => [
                        'name' => htmlspecialchars($_POST['recipient_name']),
                        'email' => htmlspecialchars($_POST['recipient_email']),
                        'phone' => htmlspecialchars($_POST['recipient_phone']),
                        'address' => htmlspecialchars($_POST['recipient_address']),
                        'city' => htmlspecialchars($_POST['recipient_city']),
                        'country' => htmlspecialchars($_POST['recipient_country']),
                        'postal_code' => htmlspecialchars($_POST['recipient_postal_code'] ?? '')
                    ],
                    'package' => [
                        'weight' => floatval($_POST['package_weight']),
                        'length' => floatval($_POST['package_length']),
                        'width' => floatval($_POST['package_width']),
                        'height' => floatval($_POST['package_height']),
                        'description' => htmlspecialchars($_POST['package_description'] ?? ''),
                        'value' => floatval($_POST['package_value'] ?? 0)
                    ],
                    'service' => htmlspecialchars($_POST['service_type']),
                    'pickup_date' => htmlspecialchars($_POST['pickup_date'] ?? ''),
                    'special_instructions' => htmlspecialchars($_POST['special_instructions'] ?? ''),
                    'insurance' => isset($_POST['insurance']) ? 'Yes' : 'No',
                    'signature_required' => isset($_POST['signature_required']) ? 'Yes' : 'No'
                ];
                
                // Generate tracking number
                $tracking_number = 'DHL' . date('Ymd') . strtoupper(substr(md5(uniqid()), 0, 8));
                
                $success_message = "Shipment created successfully! Your tracking number is: <strong>$tracking_number</strong>";
            }
        }
        ?>

        <?php if ($success_message): ?>
            <div class="success-message">
                <h3>✅ Shipment Created!</h3>
                <p><?php echo $success_message; ?></p>
                <p>You will receive a confirmation email shortly. You can track your package using the tracking number above.</p>
            </div>
        <?php endif; ?>

        <div class="shipping-form">
            <form method="POST" action="">
                <!-- Sender Information -->
                <div class="form-section">
                    <h3>📤 Sender Information</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="sender_name">Full Name <span class="required">*</span></label>
                            <input type="text" id="sender_name" name="sender_name" 
                                   value="<?php echo isset($_POST['sender_name']) ? htmlspecialchars($_POST['sender_name']) : ''; ?>"
                                   placeholder="Enter sender's full name" required>
                        </div>
                        <div class="form-group">
                            <label for="sender_email">Email Address <span class="required">*</span></label>
                            <input type="email" id="sender_email" name="sender_email" 
                                   value="<?php echo isset($_POST['sender_email']) ? htmlspecialchars($_POST['sender_email']) : ''; ?>"
                                   placeholder="sender@example.com" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="sender_phone">Phone Number <span class="required">*</span></label>
                            <input type="tel" id="sender_phone" name="sender_phone" 
                                   value="<?php echo isset($_POST['sender_phone']) ? htmlspecialchars($_POST['sender_phone']) : ''; ?>"
                                   placeholder="+1 (555) 123-4567" required>
                        </div>
                        <div class="form-group">
                            <label for="sender_country">Country <span class="required">*</span></label>
                            <select id="sender_country" name="sender_country" required>
                                <option value="">Select country</option>
                                <option value="US" <?php echo (isset($_POST['sender_country']) && $_POST['sender_country'] === 'US') ? 'selected' : ''; ?>>United States</option>
                                <option value="CA" <?php echo (isset($_POST['sender_country']) && $_POST['sender_country'] === 'CA') ? 'selected' : ''; ?>>Canada</option>
                                <option value="GB" <?php echo (isset($_POST['sender_country']) && $_POST['sender_country'] === 'GB') ? 'selected' : ''; ?>>United Kingdom</option>
                                <option value="DE" <?php echo (isset($_POST['sender_country']) && $_POST['sender_country'] === 'DE') ? 'selected' : ''; ?>>Germany</option>
                                <option value="FR" <?php echo (isset($_POST['sender_country']) && $_POST['sender_country'] === 'FR') ? 'selected' : ''; ?>>France</option>
                                <option value="AU" <?php echo (isset($_POST['sender_country']) && $_POST['sender_country'] === 'AU') ? 'selected' : ''; ?>>Australia</option>
                                <option value="JP" <?php echo (isset($_POST['sender_country']) && $_POST['sender_country'] === 'JP') ? 'selected' : ''; ?>>Japan</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group full-width">
                        <label for="sender_address">Street Address <span class="required">*</span></label>
                        <input type="text" id="sender_address" name="sender_address" 
                               value="<?php echo isset($_POST['sender_address']) ? htmlspecialchars($_POST['sender_address']) : ''; ?>"
                               placeholder="123 Main Street" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="sender_city">City <span class="required">*</span></label>
                            <input type="text" id="sender_city" name="sender_city" 
                                   value="<?php echo isset($_POST['sender_city']) ? htmlspecialchars($_POST['sender_city']) : ''; ?>"
                                   placeholder="City name" required>
                        </div>
                        <div class="form-group">
                            <label for="sender_postal_code">Postal Code</label>
                            <input type="text" id="sender_postal_code" name="sender_postal_code" 
                                   value="<?php echo isset($_POST['sender_postal_code']) ? htmlspecialchars($_POST['sender_postal_code']) : ''; ?>"
                                   placeholder="12345">
                        </div>
                    </div>
                </div>

                <!-- Recipient Information -->
                <div class="form-section">
                    <h3>📥 Recipient Information</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="recipient_name">Full Name <span class="required">*</span></label>
                            <input type="text" id="recipient_name" name="recipient_name" 
                                   value="<?php echo isset($_POST['recipient_name']) ? htmlspecialchars($_POST['recipient_name']) : ''; ?>"
                                   placeholder="Enter recipient's full name" required>
                        </div>
                        <div class="form-group">
                            <label for="recipient_email">Email Address <span class="required">*</span></label>
                            <input type="email" id="recipient_email" name="recipient_email" 
                                   value="<?php echo isset($_POST['recipient_email']) ? htmlspecialchars($_POST['recipient_email']) : ''; ?>"
                                   placeholder="recipient@example.com" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="recipient_phone">Phone Number <span class="required">*</span></label>
                            <input type="tel" id="recipient_phone" name="recipient_phone" 
                                   value="<?php echo isset($_POST['recipient_phone']) ? htmlspecialchars($_POST['recipient_phone']) : ''; ?>"
                                   placeholder="+1 (555) 123-4567" required>
                        </div>
                        <div class="form-group">
                            <label for="recipient_country">Country <span class="required">*</span></label>
                            <select id="recipient_country" name="recipient_country" required>
                                <option value="">Select country</option>
                                <option value="US" <?php echo (isset($_POST['recipient_country']) && $_POST['recipient_country'] === 'US') ? 'selected' : ''; ?>>United States</option>
                                <option value="CA" <?php echo (isset($_POST['recipient_country']) && $_POST['recipient_country'] === 'CA') ? 'selected' : ''; ?>>Canada</option>
                                <option value="GB" <?php echo (isset($_POST['recipient_country']) && $_POST['recipient_country'] === 'GB') ? 'selected' : ''; ?>>United Kingdom</option>
                                <option value="DE" <?php echo (isset($_POST['recipient_country']) && $_POST['recipient_country'] === 'DE') ? 'selected' : ''; ?>>Germany</option>
                                <option value="FR" <?php echo (isset($_POST['recipient_country']) && $_POST['recipient_country'] === 'FR') ? 'selected' : ''; ?>>France</option>
                                <option value="AU" <?php echo (isset($_POST['recipient_country']) && $_POST['recipient_country'] === 'AU') ? 'selected' : ''; ?>>Australia</option>
                                <option value="JP" <?php echo (isset($_POST['recipient_country']) && $_POST['recipient_country'] === 'JP') ? 'selected' : ''; ?>>Japan</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group full-width">
                        <label for="recipient_address">Street Address <span class="required">*</span></label>
                        <input type="text" id="recipient_address" name="recipient_address" 
                               value="<?php echo isset($_POST['recipient_address']) ? htmlspecialchars($_POST['recipient_address']) : ''; ?>"
                               placeholder="456 Oak Avenue" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="recipient_city">City <span class="required">*</span></label>
                            <input type="text" id="recipient_city" name="recipient_city" 
                                   value="<?php echo isset($_POST['recipient_city']) ? htmlspecialchars($_POST['recipient_city']) : ''; ?>"
                                   placeholder="City name" required>
                        </div>
                        <div class="form-group">
                            <label for="recipient_postal_code">Postal Code</label>
                            <input type="text" id="recipient_postal_code" name="recipient_postal_code" 
                                   value="<?php echo isset($_POST['recipient_postal_code']) ? htmlspecialchars($_POST['recipient_postal_code']) : ''; ?>"
                                   placeholder="12345">
                        </div>
                    </div>
                </div>

                <!-- Package Details -->
                <div class="form-section">
                    <h3>📦 Package Details</h3>
                    <div class="form-group.three-columns">
                        <div class="form-group">
                            <label for="package_weight">Weight (kg) <span class="required">*</span></label>
                            <input type="number" id="package_weight" name="package_weight" step="0.1" min="0.1" max="1000" 
                                   value="<?php echo isset($_POST['package_weight']) ? htmlspecialchars($_POST['package_weight']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="package_length">Length (cm) <span class="required">*</span></label>
                            <input type="number" id="package_length" name="package_length" step="0.1" min="1" max="300" 
                                   value="<?php echo isset($_POST['package_length']) ? htmlspecialchars($_POST['package_length']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="package_width">Width (cm) <span class="required">*</span></label>
                            <input type="number" id="package_width" name="package_width" step="0.1" min="1" max="300" 
                                   value="<?php echo isset($_POST['package_width']) ? htmlspecialchars($_POST['package_width']) : ''; ?>" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="package_height">Height (cm) <span class="required">*</span></label>
                            <input type="number" id="package_height" name="package_height" step="0.1" min="1" max="300" 
                                   value="<?php echo isset($_POST['package_height']) ? htmlspecialchars($_POST['package_height']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="package_value">Declared Value ($)</label>
                            <input type="number" id="package_value" name="package_value" step="0.01" min="0" 
                                   value="<?php echo isset($_POST['package_value']) ? htmlspecialchars($_POST['package_value']) : ''; ?>"
                                   placeholder="0.00">
                        </div>
                    </div>
                    <div class="form-group full-width">
                        <label for="package_description">Package Description</label>
                        <textarea id="package_description" name="package_description" 
                                  placeholder="Describe the contents of your package..."><?php echo isset($_POST['package_description']) ? htmlspecialchars($_POST['package_description']) : ''; ?></textarea>
                    </div>
                </div>

                <!-- Shipping Options -->
                <div class="form-section">
                    <h3>🚚 Shipping Options</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="service_type">Service Type <span class="required">*</span></label>
                            <select id="service_type" name="service_type" required>
                                <option value="">Select service</option>
                                <option value="express_worldwide" <?php echo (isset($_POST['service_type']) && $_POST['service_type'] === 'express_worldwide') ? 'selected' : ''; ?>>DHL Express Worldwide</option>
                                <option value="express_economy" <?php echo (isset($_POST['service_type']) && $_POST['service_type'] === 'express_economy') ? 'selected' : ''; ?>>DHL Express Economy</option>
                                <option value="express_saver" <?php echo (isset($_POST['service_type']) && $_POST['service_type'] === 'express_saver') ? 'selected' : ''; ?>>DHL Express Saver</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="pickup_date">Preferred Pickup Date</label>
                            <input type="date" id="pickup_date" name="pickup_date" 
                                   value="<?php echo isset($_POST['pickup_date']) ? htmlspecialchars($_POST['pickup_date']) : ''; ?>">
                        </div>
                    </div>
                    <div class="form-group full-width">
                        <label for="special_instructions">Special Instructions</label>
                        <textarea id="special_instructions" name="special_instructions" 
                                  placeholder="Any special handling instructions or notes for the courier..."><?php echo isset($_POST['special_instructions']) ? htmlspecialchars($_POST['special_instructions']) : ''; ?></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" id="insurance" name="insurance" 
                                       <?php echo (isset($_POST['insurance'])) ? 'checked' : ''; ?>>
                                <label for="insurance">Add additional insurance coverage</label>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="checkbox-group">
                                <input type="checkbox" id="signature_required" name="signature_required" 
                                       <?php echo (isset($_POST['signature_required'])) ? 'checked' : ''; ?>>
                                <label for="signature_required">Signature required upon delivery</label>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="submit-btn">Create Shipment</button>
            </form>
        </div>
    </main>

    <script>
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const weight = parseFloat(document.getElementById('package_weight').value);
            const length = parseFloat(document.getElementById('package_length').value);
            const width = parseFloat(document.getElementById('package_width').value);
            const height = parseFloat(document.getElementById('package_height').value);
            
            if (weight <= 0 || length <= 0 || width <= 0 || height <= 0) {
                e.preventDefault();
                alert('Please enter valid package dimensions and weight (greater than 0)');
                return false;
            }
            
            if (weight > 1000) {
                e.preventDefault();
                alert('Package weight cannot exceed 1000 kg');
                return false;
            }
            
            if (length > 300 || width > 300 || height > 300) {
                e.preventDefault();
                alert('Package dimensions cannot exceed 300 cm');
                return false;
            }
        });
    </script>
</body>
</html>
