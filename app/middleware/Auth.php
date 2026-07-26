<?php
/**
 * Authentication Middleware
 * Handles session checking and authentication
 */

class Auth {
    private static $sessionName = 'atu_user';
    private static $sessionTimeout = SESSION_TIMEOUT;

    /**
     * Start session
     */
    public static function startSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
            session_set_cookie_params([
                'lifetime' => self::$sessionTimeout,
                'path' => '/',
                'domain' => $_SERVER['HTTP_HOST'],
                'secure' => isset($_SERVER['HTTPS']),
                'httponly' => true,
                'samesite' => 'Strict'
            ]);
        }
    }

    /**
     * Login user
     */
    public static function login($user) {
        self::startSession();
        $_SESSION[self::$sessionName] = $user;
        $_SESSION['last_activity'] = time();
        return true;
    }

    /**
     * Check if user is logged in
     */
    public static function isLoggedIn() {
        self::startSession();
        
        if (!isset($_SESSION[self::$sessionName])) {
            return false;
        }

        // Check session timeout
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > self::$sessionTimeout) {
            self::logout();
            return false;
        }

        $_SESSION['last_activity'] = time();
        return true;
    }

    /**
     * Get logged in user
     */
    public static function user() {
        self::startSession();
        return $_SESSION[self::$sessionName] ?? null;
    }

    /**
     * Check if user has specific role
     */
    public static function hasRole($role) {
        $user = self::user();
        return $user && $user['role'] === $role;
    }

    /**
     * Check if user has any of the roles
     */
    public static function hasAnyRole($roles) {
        $user = self::user();
        return $user && in_array($user['role'], $roles);
    }

    /**
     * Logout user
     */
    public static function logout() {
        self::startSession();
        session_unset();
        session_destroy();
        return true;
    }

    /**
     * Generate CSRF token
     */
    public static function generateToken() {
        self::startSession();
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Verify CSRF token
     */
    public static function verifyToken($token) {
        self::startSession();
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}
