<?php
/**
 * Database Seeder
 * Seeds initial data including SuperAdmin user
 */

require_once __DIR__ . '/common/db.php';
require_once __DIR__ . '/enums/roleType.php';
require_once __DIR__ . '/enums/userType.php';
require_once __DIR__ . '/utils/helpers.php';

class DatabaseSeeder {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    /**
     * Run all seeders
     */
    public function run() {
        echo "Starting database seeding...\n";
        
        try {
            $this->seedSuperAdmin();
            echo "Database seeding completed successfully!\n";
        } catch (Exception $e) {
            echo "Error during seeding: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Seed SuperAdmin user
     */
    private function seedSuperAdmin() {
        // Check if superadmin already exists
        $existingAdmin = $this->db->fetch(
            "SELECT id FROM users WHERE email = ? OR username = ?", 
            ['root@admin.com', 'rootadmin']
        );

        if ($existingAdmin) {
            echo "SuperAdmin user already exists. Skipping...\n";
            return;
        }

        // Create superadmin user
        $hashedPassword = hashPassword('root@123');
        $timestamp = getCurrentTimestamp();

        $sql = "INSERT INTO users (username, email, password, roleType, userType, created_at, updated_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $userId = $this->db->insert($sql, [
            'rootadmin',
            'root@admin.com',
            $hashedPassword,
            RoleType::SUPERADMIN,
            UserType::ADMIN,
            $timestamp,
            $timestamp
        ]);

        echo "SuperAdmin user created successfully with ID: $userId\n";
        echo "Credentials:\n";
        echo "  Username: rootadmin\n";
        echo "  Email: root@admin.com\n";
        echo "  Password: root@123\n";
    }

    /**
     * Seed sample users (optional)
     */
    private function seedSampleUsers() {
        echo "Seeding sample users...\n";

        $sampleUsers = [
            [
                'username' => 'admin1',
                'email' => 'admin@umberstore.com',
                'password' => 'admin123',
                'roleType' => RoleType::ADMIN,
                'userType' => UserType::ADMIN
            ],
            [
                'username' => 'user1',
                'email' => 'user@example.com',
                'password' => 'user123',
                'roleType' => RoleType::USER,
                'userType' => UserType::USER
            ],
            [
                'username' => 'vendor1',
                'email' => 'vendor@example.com',
                'password' => 'vendor123',
                'roleType' => RoleType::VENDOR,
                'userType' => UserType::VENDOR
            ]
        ];

        foreach ($sampleUsers as $user) {
            try {
                // Check if user already exists
                $existing = $this->db->fetch(
                    "SELECT id FROM users WHERE email = ? OR username = ?", 
                    [$user['email'], $user['username']]
                );

                if ($existing) {
                    echo "User {$user['username']} already exists. Skipping...\n";
                    continue;
                }

                $hashedPassword = hashPassword($user['password']);
                $timestamp = getCurrentTimestamp();

                $sql = "INSERT INTO users (username, email, password, roleType, userType, created_at, updated_at) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)";

                $userId = $this->db->insert($sql, [
                    $user['username'],
                    $user['email'],
                    $hashedPassword,
                    $user['roleType'],
                    $user['userType'],
                    $timestamp,
                    $timestamp
                ]);

                echo "Sample user {$user['username']} created with ID: $userId\n";

            } catch (Exception $e) {
                echo "Error creating user {$user['username']}: " . $e->getMessage() . "\n";
            }
        }
    }
}

// Check if this file is being run directly
if (php_sapi_name() === 'cli' || (isset($_GET['seed']) && $_GET['seed'] === 'true')) {
    $seeder = new DatabaseSeeder();
    $seeder->run();
} else {
    echo "Database seeder can be run via command line or by adding ?seed=true to the URL";
}
?>
