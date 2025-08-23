<?php
/**
 * Fixed Database Setup and Installation Script
 * Creates database tables and seeds initial data with proper error handling
 */

// Configuration
$config = [
    'host' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'umber_store'
];

try {
    echo "<!DOCTYPE html><html><head><title>UmBer Store Setup - Fixed</title>";
    echo "<style>body{font-family:Arial;margin:40px;background:#f5f5f5;}";
    echo ".container{background:white;padding:30px;border-radius:8px;max-width:800px;}";
    echo ".success{color:#28a745;} .error{color:#dc3545;} .info{color:#17a2b8;}";
    echo "pre{background:#f8f9fa;padding:15px;border-radius:4px;overflow-x:auto;}</style></head><body>";
    echo "<div class='container'>";
    echo "<h1>🛒 UmBer Store Database Setup (Fixed Version)</h1>";

    // Step 1: Connect to MySQL (without database)
    echo "<h3>Step 1: Connecting to MySQL Server...</h3>";
    $pdo = new PDO(
        "mysql:host={$config['host']};charset=utf8mb4", 
        $config['username'], 
        $config['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
    echo "<p class='success'>✅ Connected to MySQL server successfully!</p>";

    // Step 1.5: Set SQL Mode to handle strict mode issues
    echo "<h3>Step 1.5: Configuring MySQL Settings...</h3>";
    $pdo->exec("SET sql_mode = 'TRADITIONAL'");
    echo "<p class='success'>✅ MySQL configuration updated!</p>";

    // Step 2: Create database
    echo "<h3>Step 2: Creating Database...</h3>";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS {$config['database']} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE {$config['database']}");
    echo "<p class='success'>✅ Database '{$config['database']}' created/selected successfully!</p>";

    // Step 3: Drop existing tables if they exist (for clean install)
    echo "<h3>Step 3: Cleaning Previous Installation...</h3>";
    $dropTables = [
        'DROP TABLE IF EXISTS user_profiles',
        'DROP TABLE IF EXISTS password_reset_tokens', 
        'DROP TABLE IF EXISTS user_sessions',
        'DROP TABLE IF EXISTS users'
    ];
    
    foreach ($dropTables as $dropSql) {
        $pdo->exec($dropSql);
    }
    echo "<p class='success'>✅ Previous tables cleaned successfully!</p>";

    // Step 4: Create tables with fixed schema
    echo "<h3>Step 4: Creating Tables...</h3>";
    
    // Users table
    $createUsers = "
    CREATE TABLE users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(255) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        roleType INT NOT NULL DEFAULT 3 COMMENT '1=SUPERADMIN, 2=ADMIN, 3=USER, 4=VENDOR',
        userType ENUM('ADMIN', 'USER', 'VENDOR') NOT NULL DEFAULT 'USER',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        
        INDEX idx_email (email),
        INDEX idx_username (username),
        INDEX idx_role_type (roleType),
        INDEX idx_user_type (userType),
        INDEX idx_created_at (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($createUsers);
    echo "<p class='success'>✅ Users table created!</p>";

    // User sessions table
    $createSessions = "
    CREATE TABLE user_sessions (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        session_token VARCHAR(255) UNIQUE NOT NULL,
        ip_address VARCHAR(45) NULL,
        user_agent TEXT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        expires_at TIMESTAMP NULL DEFAULT NULL,
        
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        INDEX idx_user_id (user_id),
        INDEX idx_session_token (session_token),
        INDEX idx_expires_at (expires_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($createSessions);
    echo "<p class='success'>✅ User sessions table created!</p>";

    // Password reset tokens table
    $createResetTokens = "
    CREATE TABLE password_reset_tokens (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT NOT NULL,
        token VARCHAR(255) UNIQUE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        expires_at TIMESTAMP NULL DEFAULT NULL,
        used_at TIMESTAMP NULL DEFAULT NULL,
        
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        INDEX idx_user_id (user_id),
        INDEX idx_token (token),
        INDEX idx_expires_at (expires_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($createResetTokens);
    echo "<p class='success'>✅ Password reset tokens table created!</p>";

    // User profiles table
    $createProfiles = "
    CREATE TABLE user_profiles (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT UNIQUE NOT NULL,
        first_name VARCHAR(100) NULL,
        last_name VARCHAR(100) NULL,
        phone VARCHAR(20) NULL,
        date_of_birth DATE NULL,
        gender ENUM('MALE', 'FEMALE', 'OTHER') NULL,
        profile_image VARCHAR(255) NULL,
        bio TEXT NULL,
        address_line1 VARCHAR(255) NULL,
        address_line2 VARCHAR(255) NULL,
        city VARCHAR(100) NULL,
        state VARCHAR(100) NULL,
        postal_code VARCHAR(20) NULL,
        country VARCHAR(100) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        INDEX idx_user_id (user_id),
        INDEX idx_city (city),
        INDEX idx_country (country)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($createProfiles);
    echo "<p class='success'>✅ User profiles table created!</p>";

    // Step 5: Seed data
    echo "<h3>Step 5: Seeding Initial Data...</h3>";
    
    // Check if superadmin exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE roleType = 1");
    $stmt->execute();
    $superAdminExists = $stmt->fetchColumn() > 0;

    if (!$superAdminExists) {
        // Create superadmin user with proper password hash
        $hashedPassword = password_hash('root@123', PASSWORD_DEFAULT);
        $timestamp = date('Y-m-d H:i:s');

        $stmt = $pdo->prepare("
            INSERT INTO users (username, email, password, roleType, userType, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        $result = $stmt->execute([
            'rootadmin',
            'root@admin.com',
            $hashedPassword,
            1, // SUPERADMIN
            'ADMIN',
            $timestamp,
            $timestamp
        ]);

        if ($result) {
            echo "<p class='success'>✅ SuperAdmin user created successfully!</p>";
            echo "<div class='info'>";
            echo "<h4>🔐 SuperAdmin Credentials:</h4>";
            echo "<pre>";
            echo "Username: rootadmin\n";
            echo "Email: root@admin.com\n";
            echo "Password: root@123\n";
            echo "Role: SUPERADMIN (1)\n";
            echo "Type: ADMIN";
            echo "</pre>";
            echo "</div>";
        }
    } else {
        echo "<p class='info'>ℹ️ SuperAdmin user already exists. Skipping...</p>";
    }

    // Step 6: Test database connection using our DB class
    echo "<h3>Step 6: Testing Database Connection...</h3>";
    
    // Test if our files exist
    $dbFile = __DIR__ . '/common/db.php';
    if (file_exists($dbFile)) {
        require_once $dbFile;
        
        try {
            $db = Database::getInstance();
            $testQuery = $db->fetch("SELECT COUNT(*) as count FROM users");
            echo "<p class='success'>✅ Database connection test successful! Found {$testQuery['count']} users in database.</p>";
        } catch (Exception $e) {
            echo "<p class='error'>⚠️ Database class test failed: " . htmlspecialchars($e->getMessage()) . "</p>";
            echo "<p class='info'>Note: This might be due to database configuration. You can still proceed.</p>";
        }
    } else {
        echo "<p class='info'>ℹ️ Database class not found at expected location. Manual testing only.</p>";
    }

    // Step 7: Setup summary
    echo "<h3>🎉 Setup Complete!</h3>";
    echo "<div class='success'>";
    echo "<h4>✅ Successfully Created:</h4>";
    echo "<ul>";
    echo "<li>✅ Database: {$config['database']}</li>";
    echo "<li>✅ Users table with authentication fields</li>";
    echo "<li>✅ User sessions table for session management</li>";
    echo "<li>✅ Password reset tokens table</li>";
    echo "<li>✅ User profiles table for extended information</li>";
    echo "<li>✅ SuperAdmin user account</li>";
    echo "</ul>";
    echo "</div>";

    echo "<div class='info'>";
    echo "<h4>🚀 Ready to Test:</h4>";
    echo "<ol>";
    echo "<li><a href='signup.php' target='_blank' style='color:#007bff;'>Test User Registration →</a></li>";
    echo "<li><a href='login.html' target='_blank' style='color:#007bff;'>Test User Login (if available) →</a></li>";
    echo "<li>Check database in phpMyAdmin: <a href='http://localhost/phpmyadmin' target='_blank' style='color:#007bff;'>http://localhost/phpmyadmin →</a></li>";
    echo "</ol>";
    echo "</div>";

    echo "<div class='info'>";
    echo "<h4>📊 Database Information:</h4>";
    echo "<pre>";
    echo "Database Name: {$config['database']}\n";
    echo "Tables Created: 4\n";
    echo "SuperAdmin ID: 1\n";
    echo "Connection: PDO MySQL\n";
    echo "Character Set: utf8mb4\n";
    echo "Collation: utf8mb4_unicode_ci";
    echo "</pre>";
    echo "</div>";

} catch (PDOException $e) {
    echo "<p class='error'>❌ Database Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<div class='info'>";
    echo "<h4>🔧 Troubleshooting Tips:</h4>";
    echo "<ul>";
    echo "<li>Make sure XAMPP MySQL service is running</li>";
    echo "<li>Check if port 3306 is available</li>";
    echo "<li>Verify MySQL root user has no password</li>";
    echo "<li>Try restarting XAMPP services</li>";
    echo "</ul>";
    echo "</div>";
} catch (Exception $e) {
    echo "<p class='error'>❌ Setup failed: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Please check your configuration and try again.</p>";
}

echo "</div></body></html>";
?>
