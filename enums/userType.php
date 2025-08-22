<?php
/**
 * User Type Enumeration
 * Defines user categories/types
 */

class UserType {
    const ADMIN = 'ADMIN';
    const USER = 'USER';
    const VENDOR = 'VENDOR';

    /**
     * Get all user types
     */
    public static function getAll() {
        return [
            self::ADMIN,
            self::USER,
            self::VENDOR
        ];
    }

    /**
     * Check if user type is valid
     */
    public static function isValid($userType) {
        return in_array($userType, self::getAll());
    }

    /**
     * Get default user type for registration
     */
    public static function getDefault() {
        return self::USER;
    }

    /**
     * Get user type with display formatting
     */
    public static function getDisplayName($userType) {
        switch ($userType) {
            case self::ADMIN:
                return 'Administrator';
            case self::USER:
                return 'Customer';
            case self::VENDOR:
                return 'Vendor';
            default:
                return 'Unknown';
        }
    }

    /**
     * Get user types for dropdown/select options
     */
    public static function getOptions() {
        return [
            self::ADMIN => self::getDisplayName(self::ADMIN),
            self::USER => self::getDisplayName(self::USER),
            self::VENDOR => self::getDisplayName(self::VENDOR)
        ];
    }
}
?>
