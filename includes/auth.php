<?php
// includes/auth.php - Complete version
session_start();

class Auth {
    
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']) && isset($_SESSION['role']);
    }
    
    public static function isAdmin() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }
    
    public static function isUser() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'user';
    }
    
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            $_SESSION['error'] = "Please login to access this page";
            header("Location: ../login.php");
            exit();
        }
    }
    
    public static function requireAdmin() {
        self::requireLogin();
        if (!self::isAdmin()) {
            $_SESSION['error'] = "Access denied. Admin only.";
            header("Location: ../dashboard/user_dashboard.php");
            exit();
        }
    }
    
    public static function requireUser() {
        self::requireLogin();
        if (!self::isUser()) {
            $_SESSION['error'] = "Access denied.";
            header("Location: ../dashboard/admin_dashboard.php");
            exit();
        }
    }
    
    public static function login($user_id, $user_name, $role) {
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_name'] = $user_name;
        $_SESSION['role'] = $role;
        $_SESSION['login_time'] = time();
    }
    
    public static function logout() {
        session_destroy();
        header("Location: ../index.php");
        exit();
    }
    
    public static function getCurrentUser() {
        if(self::isLoggedIn()) {
            return [
                'id' => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'],
                'role' => $_SESSION['role']
            ];
        }
        return null;
    }
}

// Helper functions
function isLoggedIn() { return Auth::isLoggedIn(); }
function isAdmin() { return Auth::isAdmin(); }
function requireLogin() { Auth::requireLogin(); }
function requireAdmin() { Auth::requireAdmin(); }
?>