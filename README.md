# DHL Close Functional Form

A professional PHP-based form for closing DHL accounts or shipments, featuring internal CSS styling and form validation.

## Features

- **Professional Design**: Modern, responsive design with DHL brand colors
- **Form Validation**: Server-side validation for required fields
- **Responsive Layout**: Works on desktop and mobile devices
- **Internal CSS**: All styling is contained within the HTML file
- **Form Persistence**: Form data is preserved on validation errors
- **Security**: Input sanitization to prevent XSS attacks

## Form Fields

### Required Fields
- Account Number
- Account Holder Name
- Email Address
- Phone Number
- Reason for Closure
- Confirmation Checkbox

### Optional Fields
- Account Type (Business, Personal, Enterprise, Government)
- Preferred Close Date
- Additional Notes
- Confirmation Email Preference

## Setup Instructions

1. **Server Requirements**: PHP 7.0 or higher
2. **File Placement**: Upload `dhl_close_form.php` to your web server
3. **Access**: Navigate to the file in your web browser

## Customization

### Styling
All CSS is internal and can be modified within the `<style>` tags in the HTML head section.

### Form Processing
The form currently displays a success message. To integrate with your system:

1. **Database Integration**: Add database connection and insert queries
2. **Email Notifications**: Implement email sending functionality
3. **Business Logic**: Add your specific closure processing logic

### Example Database Integration
```php
// Add this after form validation
if (empty($missing_fields)) {
    // Database connection
    $pdo = new PDO("mysql:host=localhost;dbname=your_database", "username", "password");
    
    // Insert closure request
    $stmt = $pdo->prepare("INSERT INTO closure_requests (account_number, account_holder, email, phone, close_reason, close_date, account_type, additional_notes, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$account_number, $account_holder, $email, $phone, $close_reason, $close_date, $account_type, $additional_notes]);
    
    $success_message = "Your DHL closure request has been submitted successfully!";
}
```

## Browser Compatibility

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## Security Notes

- Form inputs are sanitized using `htmlspecialchars()`
- Required field validation prevents empty submissions
- Consider adding CSRF protection for production use
- Implement rate limiting for production environments

## License

This code is provided as-is for educational and development purposes.
