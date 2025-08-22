<?php
/**
 * Role Type Enumeration
 * Defines user role hierarchy levels
 */

class RoleType {
    const SUPERADMIN = 1;
    const ADMIN = 2;
    const USER = 3;
    const VENDOR = 4;

    /**
     * Get all role types
     */
    public static function getAll() {
        return [
            self::SUPERADMIN => 'SUPERADMIN',
            self::ADMIN => 'ADMIN',
            self::USER => 'USER',
            self::VENDOR => 'VENDOR'
        ];
    }

    /**
     * Get role name by ID
     */
    public static function getName($roleId) {
        $roles = self::getAll();
        return isset($roles[$roleId]) ? $roles[$roleId] : 'UNKNOWN';
    }

    /**
     * Get role ID by name
     */
    public static function getId($roleName) {
        $roles = array_flip(self::getAll());
        return isset($roles[$roleName]) ? $roles[$roleName] : null;
    }

    /**
     * Check if role exists
     */
    public static function isValid($roleId) {
        return array_key_exists($roleId, self::getAll());
    }

    /**
     * Check if user has higher or equal privilege
     */
    public static function hasPrivilege($userRole, $requiredRole) {
        return $userRole <= $requiredRole;
    }

    /**
     * Get default role for new users
     */
    public static function getDefaultRole() {
        return self::USER;
    }
}
?>
