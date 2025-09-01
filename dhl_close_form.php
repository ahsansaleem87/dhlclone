<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DHL Close Functional Form</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #1e3a8a 0%, #1f2937 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            font-weight: 300;
        }

        .header p {
            font-size: 1.1em;
            opacity: 0.9;
        }

        .form-container {
            padding: 40px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 0.95em;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s ease;
            background: #fafbfc;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="tel"]:focus,
        input[type="date"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #1e3a8a;
            background: white;
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1);
        }

        select {
            cursor: pointer;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .radio-group {
            display: flex;
            gap: 20px;
            margin-top: 10px;
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .radio-option input[type="radio"] {
            width: auto;
            margin: 0;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
        }

        .checkbox-group input[type="checkbox"] {
            width: auto;
            margin: 0;
        }

        .submit-btn {
            background: linear-gradient(135deg, #1e3a8a 0%, #1f2937 100%);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 20px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(30, 58, 138, 0.3);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .required {
            color: #1e3a8a;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }

        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .container {
                margin: 10px;
                border-radius: 10px;
            }
            
            .form-container {
                padding: 20px;
            }
            
            .header {
                padding: 20px;
            }
            
            .header h1 {
                font-size: 2em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>DHL Close Functional</h1>
            <p>Complete the form below to close your DHL account or shipment</p>
        </div>

        <div class="form-container">
            <?php
            $success_message = '';
            $error_message = '';

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Basic validation
                $required_fields = ['account_number', 'account_holder', 'email', 'phone', 'close_reason'];
                $missing_fields = [];
                
                foreach ($required_fields as $field) {
                    if (empty($_POST[$field])) {
                        $missing_fields[] = $field;
                    }
                }
                
                if (empty($missing_fields)) {
                    // Process the form data
                    $account_number = htmlspecialchars($_POST['account_number']);
                    $account_holder = htmlspecialchars($_POST['account_holder']);
                    $email = htmlspecialchars($_POST['email']);
                    $phone = htmlspecialchars($_POST['phone']);
                    $close_reason = htmlspecialchars($_POST['close_reason']);
                    $close_date = htmlspecialchars($_POST['close_date']);
                    $account_type = htmlspecialchars($_POST['account_type']);
                    $additional_notes = htmlspecialchars($_POST['additional_notes']);
                    $confirm_closure = isset($_POST['confirm_closure']) ? 'Yes' : 'No';
                    
                    // Here you would typically:
                    // 1. Save to database
                    // 2. Send confirmation email
                    // 3. Process the closure
                    
                    $success_message = "Your DHL closure request has been submitted successfully! Account: $account_number";
                } else {
                    $error_message = "Please fill in all required fields: " . implode(', ', $missing_fields);
                }
            }
            ?>

            <?php if ($success_message): ?>
                <div class="success-message"><?php echo $success_message; ?></div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="error-message"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label for="account_number">Account Number <span class="required">*</span></label>
                        <input type="text" id="account_number" name="account_number" 
                               value="<?php echo isset($_POST['account_number']) ? htmlspecialchars($_POST['account_number']) : ''; ?>"
                               placeholder="Enter your DHL account number" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="account_holder">Account Holder Name <span class="required">*</span></label>
                        <input type="text" id="account_holder" name="account_holder" 
                               value="<?php echo isset($_POST['account_holder']) ? htmlspecialchars($_POST['account_holder']) : ''; ?>"
                               placeholder="Full name on the account" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                               placeholder="your.email@example.com" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number <span class="required">*</span></label>
                        <input type="tel" id="phone" name="phone" 
                               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                               placeholder="+1 (555) 123-4567" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="account_type">Account Type</label>
                        <select id="account_type" name="account_type">
                            <option value="">Select account type</option>
                            <option value="business" <?php echo (isset($_POST['account_type']) && $_POST['account_type'] === 'business') ? 'selected' : ''; ?>>Business Account</option>
                            <option value="personal" <?php echo (isset($_POST['account_type']) && $_POST['account_type'] === 'personal') ? 'selected' : ''; ?>>Personal Account</option>
                            <option value="enterprise" <?php echo (isset($_POST['account_type']) && $_POST['account_type'] === 'enterprise') ? 'selected' : ''; ?>>Enterprise Account</option>
                            <option value="government" <?php echo (isset($_POST['account_type']) && $_POST['account_type'] === 'government') ? 'selected' : ''; ?>>Government Account</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="close_date">Preferred Close Date</label>
                        <input type="date" id="close_date" name="close_date" 
                               value="<?php echo isset($_POST['close_date']) ? htmlspecialchars($_POST['close_date']) : ''; ?>">
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="close_reason">Reason for Closure <span class="required">*</span></label>
                    <select id="close_reason" name="close_reason" required>
                        <option value="">Select a reason</option>
                        <option value="business_closed" <?php echo (isset($_POST['close_reason']) && $_POST['close_reason'] === 'business_closed') ? 'selected' : ''; ?>>Business Closed</option>
                        <option value="switching_provider" <?php echo (isset($_POST['close_reason']) && $_POST['close_reason'] === 'switching_provider') ? 'selected' : ''; ?>>Switching to Another Provider</option>
                        <option value="no_longer_needed" <?php echo (isset($_POST['close_reason']) && $_POST['close_reason'] === 'no_longer_needed') ? 'selected' : ''; ?>>No Longer Needed</option>
                        <option value="cost_reduction" <?php echo (isset($_POST['close_reason']) && $_POST['close_reason'] === 'cost_reduction') ? 'selected' : ''; ?>>Cost Reduction</option>
                        <option value="other" <?php echo (isset($_POST['close_reason']) && $_POST['close_reason'] === 'other') ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>

                <div class="form-group full-width">
                    <label for="additional_notes">Additional Notes</label>
                    <textarea id="additional_notes" name="additional_notes" 
                              placeholder="Please provide any additional information about your closure request..."><?php echo isset($_POST['additional_notes']) ? htmlspecialchars($_POST['additional_notes']) : ''; ?></textarea>
                </div>

                <div class="form-group full-width">
                    <div class="checkbox-group">
                        <input type="checkbox" id="confirm_closure" name="confirm_closure" 
                               <?php echo (isset($_POST['confirm_closure'])) ? 'checked' : ''; ?> required>
                        <label for="confirm_closure">I confirm that I want to close my DHL account and understand this action cannot be undone.</label>
                    </div>
                </div>

                <div class="form-group full-width">
                    <div class="checkbox-group">
                        <input type="checkbox" id="receive_confirmation" name="receive_confirmation" 
                               <?php echo (isset($_POST['receive_confirmation'])) ? 'checked' : ''; ?>>
                        <label for="receive_confirmation">Send me a confirmation email when the account is closed.</label>
                    </div>
                </div>

                <button type="submit" class="submit-btn">Submit Closure Request</button>
            </form>
        </div>
    </div>
</body>
</html>
