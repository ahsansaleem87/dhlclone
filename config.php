<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'db7glc2lgaczia');
define('DB_USER', 'ub3lmgzrguvq0');
define('DB_PASS', 'jafkjozsxvlp');

// Create database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Create tables if they don't exist
function createTables($pdo) {
    // Users table
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        phone VARCHAR(20),
        account_type ENUM('personal', 'business', 'enterprise', 'government') DEFAULT 'personal',
        is_admin BOOLEAN DEFAULT FALSE,
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    try {
        $pdo->exec($sql);
    } catch(PDOException $e) {
        echo "Error creating users table: " . $e->getMessage();
    }
    
    // Shipments table
    $sql = "CREATE TABLE IF NOT EXISTS shipments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        tracking_number VARCHAR(50) UNIQUE NOT NULL,
        sender_name VARCHAR(100) NOT NULL,
        sender_email VARCHAR(100) NOT NULL,
        sender_phone VARCHAR(20) NOT NULL,
        sender_address TEXT NOT NULL,
        sender_city VARCHAR(50) NOT NULL,
        sender_country VARCHAR(50) NOT NULL,
        recipient_name VARCHAR(100) NOT NULL,
        recipient_email VARCHAR(100) NOT NULL,
        recipient_phone VARCHAR(20) NOT NULL,
        recipient_address TEXT NOT NULL,
        recipient_city VARCHAR(50) NOT NULL,
        recipient_country VARCHAR(50) NOT NULL,
        package_weight DECIMAL(10,2) NOT NULL,
        package_length DECIMAL(10,2) NOT NULL,
        package_width DECIMAL(10,2) NOT NULL,
        package_height DECIMAL(10,2) NOT NULL,
        service_type VARCHAR(50) NOT NULL,
        status ENUM('pending', 'in_transit', 'delivered', 'cancelled') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
    )";
    
    try {
        $pdo->exec($sql);
    } catch(PDOException $e) {
        echo "Error creating shipments table: " . $e->getMessage();
    }
    
    // Create default admin user if not exists
    $adminCheck = $pdo->prepare("SELECT id FROM users WHERE username = 'admin'");
    $adminCheck->execute();
    
    if ($adminCheck->rowCount() == 0) {
        $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $adminSql = "INSERT INTO users (username, email, password, full_name, is_admin) 
                     VALUES ('admin', 'admin@dhl.com', ?, 'System Administrator', TRUE)";
        $adminStmt = $pdo->prepare($adminSql);
        $adminStmt->execute([$adminPassword]);
    }
}

// Initialize tables
createTables($pdo);
?>
