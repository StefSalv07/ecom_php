<?php
/**
 * Database Setup and Installation Script
 * Creates database tables and seeds initial data
 */

// Configuration
$config = [
    'host' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'umber_store'
];

try {
    echo "<!DOCTYPE html><html><head><title>UmBer Store Setup</title>";
    echo "<style>body{font-family:Arial;margin:40px;background:#f5f5f5;}";
    echo ".container{background:white;padding:30px;border-radius:8px;max-width:800px;}";
    echo ".success{color:#28a745;} .error{color:#dc3545;} .info{color:#17a2b8;}";
    echo "pre{background:#f8f9fa;padding:15px;border-radius:4px;}</style></head><body>";
    echo "<div class='container'>";
    echo "<h1>🛒 UmBer Store Database Setup</h1>";

    // Step 1: Connect to MySQL (without database)
    echo "<h3>Step 1: Connecting to MySQL Server...</h3>";
    $pdo = new PDO(
        "mysql:host={$config['host']};charset=utf8mb4", 
        $config['username'], 
        $config['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "<p class='success'>✅ Connected to MySQL server successfully!</p>";

    // Step 2: Create database
    echo "<h3>Step 2: Creating Database...</h3>";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS {$config['database']} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE {$config['database']}");
    echo "<p class='success'>✅ Database '{$config['database']}' created/selected successfully!</p>";

    // Step 3: Create tables
    echo "<h3>Step 3: Creating Tables...</h3>";
    
    // Read and execute SQL schema
    $sqlFile = __DIR__ . '/database_schema.sql';
    if (!file_exists($sqlFile)) {
        throw new Exception("SQL schema file not found: $sqlFile");
    }

    $sql = file_get_contents($sqlFile);
    
    // Split SQL statements and execute them
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    foreach ($statements as $statement) {
        if (!empty($statement) && !preg_match('/^(CREATE DATABASE|USE)/', $statement)) {
            try {
                $pdo->exec($statement);
            } catch (PDOException $e) {
                // Skip if table already exists
                if (strpos($e->getMessage(), 'already exists') === false) {
                    throw $e;
                }
            }
        }
    }
    echo "<p class='success'>✅ Database tables created successfully!</p>";

    // Step 4: Seed data
    echo "<h3>Step 4: Seeding Initial Data...</h3>";
    
    // Check if superadmin exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE roleType = 1");
    $stmt->execute();
    $superAdminExists = $stmt->fetchColumn() > 0;

    if (!$superAdminExists) {
        // Create superadmin user
        require_once __DIR__ . '/utils/helpers.php';
        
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

        echo "<p class='success'>✅ SuperAdmin user created successfully!</p>";
        echo "<div class='info'>";
        echo "<h4>🔐 SuperAdmin Credentials:</h4>";
        echo "<pre>";
        echo "Username: rootadmin\n";
        echo "Email: root@admin.com\n";
        echo "Password: root@123\n";
        echo "Role: SUPERADMIN\n";
        echo "Type: ADMIN";
        echo "</pre>";
        echo "</div>";
    } else {
        echo "<p class='info'>ℹ️ SuperAdmin user already exists. Skipping...</p>";
    }

    // Step 5: Test database connection
    echo "<h3>Step 5: Testing Database Connection...</h3>";
    require_once __DIR__ . '/common/db.php';
    
    $db = Database::getInstance();
    $testQuery = $db->fetch("SELECT COUNT(*) as count FROM users");
    echo "<p class='success'>✅ Database connection test successful! Found {$testQuery['count']} users in database.</p>";

    // Step 6: Setup summary
    echo "<h3>🎉 Setup Complete!</h3>";
    echo "<div class='success'>";
    echo "<h4>What's been set up:</h4>";
    echo "<ul>";
    echo "<li>✅ Database: {$config['database']}</li>";
    echo "<li>✅ Users table with authentication fields</li>";
    echo "<li>✅ Supporting tables (sessions, password_reset, profiles)</li>";
    echo "<li>✅ SuperAdmin user account</li>";
    echo "<li>✅ Database connection classes</li>";
    echo "<li>✅ User registration system</li>";
    echo "</ul>";
    echo "</div>";

    echo "<div class='info'>";
    echo "<h4>Next Steps:</h4>";
    echo "<ol>";
    echo "<li>Visit <a href='auth/signup.php' target='_blank'>auth/signup.php</a> to test user registration</li>";
    echo "<li>Create a login page to complement the registration</li>";
    echo "<li>Build admin dashboard for user management</li>";
    echo "<li>Implement session management and authentication</li>";
    echo "</ol>";
    echo "</div>";

    echo "<div class='info'>";
    echo "<h4>📁 Project Structure Created:</h4>";
    echo "<pre>";
    echo "/uminber_php_basics/\n";
    echo "├── common/\n";
    echo "│   └── db.php              # Database connection\n";
    echo "├── auth/\n";
    echo "│   └── signup.php          # User registration\n";
    echo "├── enums/\n";
    echo "│   ├── roleType.php        # Role enumeration\n";
    echo "│   └── userType.php        # User type enumeration\n";
    echo "├── services/\n";
    echo "│   └── UserService.php     # User business logic\n";
    echo "├── utils/\n";
    echo "│   └── helpers.php         # Utility functions\n";
    echo "├── database_schema.sql     # SQL schema\n";
    echo "├── seed_database.php       # Data seeder\n";
    echo "└── setup.php              # This setup script\n";
    echo "</pre>";
    echo "</div>";

} catch (Exception $e) {
    echo "<p class='error'>❌ Setup failed: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Please check your database configuration and try again.</p>";
}

echo "</div></body></html>";
?>
