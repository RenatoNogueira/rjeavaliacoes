<?php

class SessionManager
{
    private static $instance = null;
    private static $isInitialized = false;

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        // Prevent external instantiation
    }

    /**
     * Safely start a session if not already started
     */
    public static function start()
    {
        if (self::$isInitialized) {
            return true;
        }

        // Check if session is already active
        if (session_status() === PHP_SESSION_ACTIVE) {
            self::$isInitialized = true;
            return true;
        }

        // Start session with secure settings
        try {
            // Configure session security settings
            ini_set('session.cookie_httponly', '1');
            ini_set('session.use_only_cookies', '1');
            ini_set('session.cookie_secure', '0'); // Set to 1 for HTTPS
            ini_set('session.cookie_samesite', 'Lax');
            
            session_start();
            self::$isInitialized = true;
            return true;
        } catch (Exception $e) {
            error_log("Session start failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get session value
     */
    public static function get($key, $default = null)
    {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    /**
     * Set session value
     */
    public static function set($key, $value)
    {
        self::start();
        $_SESSION[$key] = $value;
    }

    /**
     * Check if session key exists
     */
    public static function has($key)
    {
        self::start();
        return isset($_SESSION[$key]);
    }

    /**
     * Remove session key
     */
    public static function remove($key)
    {
        self::start();
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    /**
     * Flash message - set and remove on next request
     */
    public static function flash($key, $value = null)
    {
        if ($value === null) {
            // Getting flash message
            $message = self::get('flash_' . $key);
            self::remove('flash_' . $key);
            return $message;
        } else {
            // Setting flash message
            self::set('flash_' . $key, $value);
        }
    }

    /**
     * Destroy session completely
     */
    public static function destroy()
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_unset();
            session_destroy();
            session_write_close();
            self::$isInitialized = false;
        }
    }

    /**
     * Regenerate session ID for security
     */
    public static function regenerate($deleteOld = true)
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id($deleteOld);
        }
    }

    /**
     * Check if user is logged in
     */
    public static function isLoggedIn()
    {
        return self::has('user_id') && !empty(self::get('user_id'));
    }

    /**
     * Get current user ID
     */
    public static function getUserId()
    {
        return self::get('user_id');
    }

    /**
     * Login user
     */
    public static function login($user)
    {
        self::set('user_id', $user->id);
        self::set('username', $user->username);
        self::regenerate();
    }

    /**
     * Logout user
     */
    public static function logout()
    {
        self::destroy();
    }
}