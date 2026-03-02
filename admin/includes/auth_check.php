<?php
/**
 * Authentication Check Script
 * 
 * Verifies user sessions and permissions before allowing access to protected pages
 * Place this in your includes/ directory
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Define base security parameters
define('LOGIN_PAGE', '../login.php');
define('DEFAULT_REDIRECT', '../index.php');
define('INACTIVITY_TIMEOUT', 1800); // 30 minutes in seconds

/**
 * Check if user is authenticated
 * 
 * @return bool True if authenticated, false otherwise
 */
function isAuthenticated() {
    // Check if session variables exist
    if (!isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['last_activity'])) {
        return false;
    }

    // Check inactivity timeout
    if (time() - $_SESSION['last_activity'] > INACTIVITY_TIMEOUT) {
        return false;
    }

    // Update last activity time
    $_SESSION['last_activity'] = time();

    return true;
}

/**
 * Check user permissions
 * 
 * @param string $required_role Minimum required role for access
 * @return bool True if user has sufficient permissions
 */
function hasPermission($required_role = 'user') {
    if (!isset($_SESSION['role'])) {
        return false;
    }

    // Define role hierarchy (adjust according to your needs)
    $role_hierarchy = [
        'admin' => 3,
        'manager' => 2,
        'user' => 1
    ];

    $user_level = $role_hierarchy[strtolower($_SESSION['role'])] ?? 0;
    $required_level = $role_hierarchy[strtolower($required_role)] ?? 0;

    return $user_level >= $required_level;
}

// Main authentication check
if (!isAuthenticated()) {
    // Store requested URL for redirect after login
    $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
    
    // Set error message
    $_SESSION['error'] = 'Please login to access this page';
    
    // Redirect to login page
    // header('Location: ' . LOGIN_PAGE);
    exit();
}

// Optional: Role-based access control
// Example: To require admin access for certain pages
// if (!hasPermission('admin')) {
//     $_SESSION['error'] = 'Insufficient permissions';
//     header('Location: ' . DEFAULT_REDIRECT);
//     exit();
// }

// CSRF Protection (Uncomment if needed)
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//     if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
//         $_SESSION['error'] = 'Invalid CSRF token';
//         header('Location: ' . DEFAULT_REDIRECT);
//         exit();
//     }
// }

// Regenerate session ID periodically for security
if (!isset($_SESSION['created'])) {
    $_SESSION['created'] = time();
} elseif (time() - $_SESSION['created'] > 1800) {
    session_regenerate_id(true);
    $_SESSION['created'] = time();
}
?>