<?php
/**
 * Quick Database Setup - Fixed Version
 * This version handles MySQL timestamp issues
 */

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
    echo "pre{background:#f8f9fa;padding:15px;border-radius:4px;}</style></head><body>";
    echo "<div class='container'>";
    echo "<h1>🛒 UmBer Store Database Setup (Fixed)</h1>";

    // Connect to MySQL
    echo "<h3>Step 1: Connecting to MySQL...</h3>";
    $pdo = new PDO(
        "mysql:host={$config['host']};charset=utf8mb4", 
        $config['username'], 
        $config['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "<p class='success'>✅ Connected successfully!</p>";

    // Create database
    echo "<h3>Step 2: Creating Database...</h3>";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS {$config['database']} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE {$config['database']}");
    echo "<p class='success'>✅ Database ready!</p>";

    // Create users table first (core table)
    echo "<h3>Step 3: Creating Users Table...</h3>";
    $userTableSQL = "
    CREATE TABLE IF NOT EXISTS users (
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
        INDEX idx_user_type (userType)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($userTableSQL);
    echo "<p class='success'>✅ Users table created!</p>";

    // Create supporting tables (optional)
    echo "<h3>Step 4: Creating Supporting Tables...</h3>";
    
    // User profiles table
    $profilesSQL = "
    CREATE TABLE IF NOT EXISTS user_profiles (
        id INT PRIMARY KEY AUTO_INCREMENT,
        user_id INT UNIQUE NOT NULL,
        first_name VARCHAR(100),
        last_name VARCHAR(100),
        phone VARCHAR(20),
        date_of_birth DATE,
        gender ENUM('MALE', 'FEMALE', 'OTHER'),
        profile_image VARCHAR(255),
        bio TEXT,
        address_line1 VARCHAR(255),
        address_line2 VARCHAR(255),
        city VARCHAR(100),
        state VARCHAR(100),
        postal_code VARCHAR(20),
        country VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($profilesSQL);
    echo "<p class='success'>✅ User profiles table created!</p>";

    // Create SuperAdmin user
    echo "<h3>Step 5: Creating SuperAdmin...</h3>";
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE roleType = 1");
    $stmt->execute();
    $superAdminExists = $stmt->fetchColumn() > 0;

    if (!$superAdminExists) {
        $hashedPassword = password_hash('root@123', PASSWORD_DEFAULT);
        $timestamp = date('Y-m-d H:i:s');

        $stmt = $pdo->prepare("
            INSERT INTO users (username, email, password, roleType, userType, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            'rootadmin',
            'root@admin.com',
            $hashedPassword,
            1, // SUPERADMIN
            'ADMIN',
            $timestamp,
            $timestamp
        ]);

        echo "<p class='success'>✅ SuperAdmin created!</p>";
        echo "<div class='info'>";
        echo "<h4>🔐 SuperAdmin Credentials:</h4>";
        echo "<pre>Username: rootadmin\nEmail: root@admin.com\nPassword: root@123</pre>";
        echo "</div>";
    } else {
        echo "<p class='info'>ℹ️ SuperAdmin already exists!</p>";
    }

    // Test connection
    echo "<h3>Step 6: Testing...</h3>";
    $testQuery = $pdo->query("SELECT COUNT(*) as count FROM users");
    $result = $testQuery->fetch();
    echo "<p class='success'>✅ Test successful! Found {$result['count']} users.</p>";

    echo "<h2>🎉 Setup Complete!</h2>";
    echo "<div class='success'>";
    echo "<h4>✅ What's Ready:</h4>";
    echo "<ul>";
    echo "<li>Database: umber_store</li>";
    echo "<li>Users table with authentication</li>";
    echo "<li>User profiles table</li>";
    echo "<li>SuperAdmin account</li>";
    echo "</ul>";
    echo "</div>";

    echo "<div class='info'>";
    echo "<h4>🚀 Next Steps:</h4>";
    echo "<ol>";
    echo "<li>Test registration: <a href='signup.php' target='_blank'>signup.php</a></li>";
    echo "<li>Check if form works properly</li>";
    echo "<li>Create login functionality</li>";
    echo "</ol>";
    echo "</div>";

} catch (Exception $e) {
    echo "<p class='error'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    
    if (strpos($e->getMessage(), 'Access denied') !== false) {
        echo "<p class='info'>💡 <strong>Fix:</strong> Make sure XAMPP MySQL is running!</p>";
    } elseif (strpos($e->getMessage(), 'Connection refused') !== false) {
        echo "<p class='info'>💡 <strong>Fix:</strong> Start XAMPP MySQL service first!</p>";
    } else {
        echo "<p class='info'>💡 <strong>Try:</strong> Check XAMPP control panel - MySQL should be green/running</p>";
    }
}

echo "</div></body></html>";
?>
