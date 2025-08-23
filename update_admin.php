<?php
/**
 * UPDATE ADMIN PASSWORD
 * 
 * This script updates the admin password to ensure login works
 */

require_once __DIR__ . '/common/db.php';
require_once __DIR__ . '/utils/helpers.php';

try {
    $db = getDB();
    
    // Hash the password: root@123
    $hashedPassword = hashPassword('root@123');
    
    // Update admin user password
    $sql = "UPDATE users SET password = ? WHERE email = 'root@admin.com'";
    $result = $db->execute($sql, [$hashedPassword]);
    
    if ($result > 0) {
        echo "✅ Admin password updated successfully!\n";
        echo "Email: root@admin.com\n";
        echo "Password: root@123\n";
    } else {
        echo "❌ No admin user found with email root@admin.com\n";
        echo "Creating admin user...\n";
        
        // Create admin user
        $insertSql = "INSERT INTO users (username, email, password, roleType, userType, created_at, updated_at) 
                      VALUES (?, ?, ?, ?, ?, NOW(), NOW())";
        
        $userId = $db->insert($insertSql, [
            'rootadmin',
            'root@admin.com', 
            $hashedPassword,
            1, // SUPERADMIN
            'ADMIN'
        ]);
        
        echo "✅ Admin user created with ID: $userId\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>
