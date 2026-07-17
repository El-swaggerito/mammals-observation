<?php
/**
 * AUTHENTICATION UTILITIES
 * 
 * This file provides session management and authentication helper functions
 * that are used throughout the application to control access and identify users.
 * 
 * Key concepts:
 * - PHP sessions store user data (user_id, username, role) across page requests
 * - Authentication checks verify that a user is logged in before allowing access
 * - Role-based checks (is_admin) enable different permission levels
 * - The require_login() function protects sensitive pages by redirecting anonymous users
 */

// Start or resume the PHP session to enable session variable storage
// This must be called before any output is sent to the browser
session_start();

/**
 * Check if the user is currently logged in
 * 
 * This function checks the PHP session for a 'user_id' key. If present,
 * it means the user has successfully logged in during this session.
 * This is the primary check used throughout the application to verify authentication status.
 * 
 * @return bool True if a user is logged in, false otherwise
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Get the current user's ID
 * 
 * Returns the unique database ID of the currently logged-in user.
 * This ID is used when associating new observations with the user who created them,
 * ensuring that each observation record is linked to its author.
 * 
 * @return int|null The user's ID if logged in, null otherwise
 */
function current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get the current user's username
 * 
 * Returns the human-readable username of the currently logged-in user.
 * This is displayed in the navigation bar (e.g., "Logout (john_doe)") to provide
 * visual confirmation of who is currently logged in.
 * 
 * @return string|null The username if logged in, null otherwise
 */
function current_username() {
    return $_SESSION['username'] ?? null;
}

/**
 * Get the current user's role
 * 
 * Returns the role assigned to the current user (e.g., 'user', 'admin').
 * Roles enable role-based access control (RBAC), allowing different permissions
 * for different types of users. Currently used to check if a user has admin privileges.
 * 
 * @return string|null The role name if logged in, null otherwise
 */
function current_user_role() {
    return $_SESSION['role'] ?? null;
}

/**
 * Check if the current user has the 'admin' role
 * 
 * This convenience function checks whether the logged-in user has administrative privileges.
 * Admin users can access additional features or manage other users' data.
 * This enables a simple permission system without requiring complex ACL (Access Control List) logic.
 * 
 * @return bool True if the user is an admin, false otherwise
 */
function is_admin() {
    return current_user_role() === 'admin';
}

/**
 * Require a user to be logged in
 * 
 * This is a guard function used to protect sensitive pages from unauthenticated access.
 * When called at the beginning of a protected page, it checks if the user is logged in.
 * If not, the user is immediately redirected to the login page, and script execution stops.
 * 
 * This pattern is commonly used for pages that handle sensitive data or perform privileged operations,
 * such as adding new observations, editing existing records, or accessing admin dashboards.
 * 
 * Usage example:
 *   require_login(); // Must be called before any output is sent
 *   // ... rest of protected page code
 */
function require_login() {
    if (!is_logged_in()) {
        // Send the user to the login page if they are not authenticated
        header("Location: login.php");
        // Terminate script execution to prevent any further code from running
        exit();
    }
}
?>