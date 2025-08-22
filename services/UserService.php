<?php
require_once __DIR__ . '/../common/db.php';
require_once __DIR__ . '/../enums/roleType.php';
require_once __DIR__ . '/../enums/userType.php';
require_once __DIR__ . '/../utils/helpers.php';

/**
 * User Service Class
 * Handles all user-related database operations
 */
class UserService {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    /**
     * Create new user account
     */
    public function createUser($username, $email, $password, $userType = null, $roleType = null) {
        try {
            // Set defaults if not provided
            $userType = $userType ?: UserType::getDefault();
            $roleType = $roleType ?: RoleType::getDefaultRole();

            // Validate input
            if (empty($username) || empty($email) || empty($password)) {
                throw new Exception("All fields are required");
            }

            if (!isValidEmail($email)) {
                throw new Exception("Invalid email format");
            }

            if (!isValidPassword($password)) {
                throw new Exception("Password must be at least 6 characters long");
            }

            // Check if username already exists
            if ($this->isUsernameExists($username)) {
                throw new Exception("Username already exists");
            }

            // Check if email already exists
            if ($this->isEmailExists($email)) {
                throw new Exception("Email already exists");
            }

            // Validate enums
            if (!UserType::isValid($userType)) {
                throw new Exception("Invalid user type");
            }

            if (!RoleType::isValid($roleType)) {
                throw new Exception("Invalid role type");
            }

            // Hash password
            $hashedPassword = hashPassword($password);
            $timestamp = getCurrentTimestamp();

            // Insert user
            $sql = "INSERT INTO users (username, email, password, userType, roleType, created_at, updated_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            
            $userId = $this->db->insert($sql, [
                $username,
                $email,
                $hashedPassword,
                $userType,
                $roleType,
                $timestamp,
                $timestamp
            ]);

            return [
                'id' => $userId,
                'username' => $username,
                'email' => $email,
                'userType' => $userType,
                'roleType' => $roleType
            ];

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Get user by ID
     */
    public function getUserById($userId) {
        $sql = "SELECT id, username, email, userType, roleType, created_at, updated_at 
                FROM users WHERE id = ?";
        return $this->db->fetch($sql, [$userId]);
    }

    /**
     * Get user by email
     */
    public function getUserByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = ?";
        return $this->db->fetch($sql, [$email]);
    }

    /**
     * Get user by username
     */
    public function getUserByUsername($username) {
        $sql = "SELECT * FROM users WHERE username = ?";
        return $this->db->fetch($sql, [$username]);
    }

    /**
     * Check if username exists
     */
    public function isUsernameExists($username) {
        $sql = "SELECT COUNT(*) as count FROM users WHERE username = ?";
        $result = $this->db->fetch($sql, [$username]);
        return $result['count'] > 0;
    }

    /**
     * Check if email exists
     */
    public function isEmailExists($email) {
        $sql = "SELECT COUNT(*) as count FROM users WHERE email = ?";
        $result = $this->db->fetch($sql, [$email]);
        return $result['count'] > 0;
    }

    /**
     * Authenticate user login
     */
    public function authenticateUser($email, $password) {
        try {
            $user = $this->getUserByEmail($email);
            
            if (!$user) {
                throw new Exception("Invalid email or password");
            }

            if (!verifyPassword($password, $user['password'])) {
                throw new Exception("Invalid email or password");
            }

            // Return user data without password
            unset($user['password']);
            return $user;

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Update user profile
     */
    public function updateUser($userId, $data) {
        try {
            $allowedFields = ['username', 'email'];
            $updateFields = [];
            $params = [];

            foreach ($allowedFields as $field) {
                if (isset($data[$field]) && !empty($data[$field])) {
                    $updateFields[] = "$field = ?";
                    $params[] = $data[$field];
                }
            }

            if (empty($updateFields)) {
                throw new Exception("No valid fields to update");
            }

            // Add updated_at timestamp
            $updateFields[] = "updated_at = ?";
            $params[] = getCurrentTimestamp();
            $params[] = $userId;

            $sql = "UPDATE users SET " . implode(', ', $updateFields) . " WHERE id = ?";
            
            $affectedRows = $this->db->execute($sql, $params);
            
            if ($affectedRows === 0) {
                throw new Exception("User not found or no changes made");
            }

            return $this->getUserById($userId);

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Change user password
     */
    public function changePassword($userId, $currentPassword, $newPassword) {
        try {
            // Get user data
            $user = $this->getUserById($userId);
            if (!$user) {
                throw new Exception("User not found");
            }

            // Get full user data with password for verification
            $fullUser = $this->db->fetch("SELECT * FROM users WHERE id = ?", [$userId]);
            
            // Verify current password
            if (!verifyPassword($currentPassword, $fullUser['password'])) {
                throw new Exception("Current password is incorrect");
            }

            // Validate new password
            if (!isValidPassword($newPassword)) {
                throw new Exception("New password must be at least 6 characters long");
            }

            // Hash new password
            $hashedPassword = hashPassword($newPassword);
            
            // Update password
            $sql = "UPDATE users SET password = ?, updated_at = ? WHERE id = ?";
            $this->db->execute($sql, [$hashedPassword, getCurrentTimestamp(), $userId]);

            return true;

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Get all users (admin function)
     */
    public function getAllUsers($limit = 100, $offset = 0) {
        $sql = "SELECT id, username, email, userType, roleType, created_at, updated_at 
                FROM users 
                ORDER BY created_at DESC 
                LIMIT ? OFFSET ?";
        return $this->db->fetchAll($sql, [$limit, $offset]);
    }

    /**
     * Delete user (admin function)
     */
    public function deleteUser($userId) {
        try {
            // Check if user exists
            $user = $this->getUserById($userId);
            if (!$user) {
                throw new Exception("User not found");
            }

            // Prevent deletion of superadmin
            if ($user['roleType'] == RoleType::SUPERADMIN) {
                throw new Exception("Cannot delete super admin user");
            }

            $sql = "DELETE FROM users WHERE id = ?";
            $affectedRows = $this->db->execute($sql, [$userId]);
            
            return $affectedRows > 0;

        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
?>
