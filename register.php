<?php
/**
 * USER REGISTRATION PAGE
 * 
 * This page handles new user account creation with secure password hashing,
 * input validation, and duplicate prevention. It demonstrates secure user
 * registration practices following industry standards.
 * 
 * Key features demonstrated:
 * - Form input validation (required fields, format checking)
 * - Duplicate user detection (preventing duplicate usernames/emails)
 * - Secure password hashing using bcrypt via password_hash()
 * - Database insertion with prepared statements
 * - Success/error message handling
 * - Automatic redirect for already-authenticated users
 * 
 * Security measures:
 * - Passwords are hashed using bcrypt (PASSWORD_DEFAULT algorithm)
 * - Prepared statements prevent SQL injection during insertion
 * - Duplicate checks prevent data integrity issues
 * - Input sanitization prevents XSS vulnerabilities
 * - Already logged-in users are redirected away from registration page
 */

// Load database connection utility for user data insertion
require_once 'includes/db.php';

// Load authentication utilities for redirect checking and session management
require_once 'includes/auth.php';

// =============================================================================
// REDIRECT IF ALREADY AUTHENTICATED
// =============================================================================

// Check if the user is already logged in using the is_logged_in() helper
// If they are already authenticated, they don't need to register again
if (is_logged_in()) {
    // Redirect to the home page (index.php)
    header("Location: index.php");
    // Always call exit after a header redirect to stop script execution
    exit();
}

// =============================================================================
// INITIALIZE DATABASE AND FEEDBACK VARIABLES
// =============================================================================

// Establish database connection for user data insertion
$pdo = connectDB();

// Initialize error message variable for displaying validation/registration failures
$error = '';

// Initialize success message variable for displaying successful registration
$message = '';

// =============================================================================
// REGISTRATION FORM SUBMISSION HANDLING
// =============================================================================

// Check if the request method is POST (form was submitted)
// This distinguishes between initial page load (GET) and form submission (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // -------------------------------------------------------------------------
    // CAPTURE AND SANITIZE FORM INPUTS
    // -------------------------------------------------------------------------
    
    // Retrieve the username from the form and trim whitespace from both ends
    // If not set, default to empty string
    $username = trim($_POST['username'] ?? '');
    
    // Retrieve the email from the form and trim whitespace from both ends
    // If not set, default to empty string
    $email = trim($_POST['email'] ?? '');
    
    // Retrieve the password from the form (no trimming as whitespace might be intentional)
    // If not set, default to empty string
    $password = $_POST['password'] ?? '';
    
    // -------------------------------------------------------------------------
    // VALIDATE INPUT PRESENCE
    // -------------------------------------------------------------------------
    
    // Check that all required fields were filled in
    // All three fields (username, email, password) are required for registration
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'All fields are required.';
    } else {
        // -------------------------------------------------------------------------
        // DUPLICATE USER DETECTION
        // -------------------------------------------------------------------------
        
        // Check if a user with the same username or email already exists
        // This prevents duplicate accounts and data integrity issues
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        
        // If a record was found, the username or email is already taken
        if ($stmt->fetch()) {
            $error = 'Username or email already exists.';
        } else {
            // -----------------------------------------------------------------
            // SECURE PASSWORD HASHING AND USER INSERTION
            // -----------------------------------------------------------------
            
            // Hash the password using PHP's password_hash() function
            // PASSWORD_DEFAULT uses the current strongest algorithm (currently bcrypt)
            // This creates a one-way hash that cannot be reversed to get the original password
            // The hash includes a random salt to protect against rainbow table attacks
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            
            // Prepare the INSERT statement to create the new user record
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
            
            try {
                // Execute the INSERT with the sanitized values
                // The password hash is stored, NOT the plaintext password
                $stmt->execute([$username, $email, $password_hash]);
                
                // Set success message to inform the user they can now log in
                $message = 'Registration successful! You can now log in.';
                
            } catch (PDOException $e) {
                // Catch any database errors that occur during insertion
                // Display a user-friendly error message (not the technical details)
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Register | Scottish Mammal Observations</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:ital,wght@0,500;0,600;1,400;1,500&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .auth-container { max-width: 400px; margin: 40px auto; background: #fff; padding: 32px; border: 1px solid var(--outline-variant); }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-family: var(--font-label); font-size: 12px; color: var(--on-surface-variant); text-transform: uppercase; margin-bottom: 8px; }
        .form-control { width: 100%; padding: 12px; border: 1px solid var(--outline); font-family: var(--font-body); font-size: 16px; border-radius: 4px; }
        .btn-submit { background-color: var(--primary); color: white; padding: 12px 24px; border: none; border-radius: 4px; font-weight: 600; cursor: pointer; width: 100%; }
        .alert { padding: 16px; margin-bottom: 24px; border-radius: 4px; }
        .alert-error { background-color: #fce8e6; color: #d93025; border: 1px solid #fad2cf; }
        .alert-success { background-color: #e6f4ea; color: #1e7e34; border: 1px solid #c3e6cb; }
        .auth-links { margin-top: 16px; text-align: center; }
        .auth-links a { color: var(--primary); text-decoration: underline; }
    </style>
</head>
<body>
    <header class="main-header">
        <nav class="container nav-bar">
            <div class="nav-brand">Scottish Mammal Observations</div>
            <div class="nav-links">
                <a class="nav-link" href="index.php">Species Index</a>
                <a class="nav-link" href="map.php">Map View</a>
                <a class="nav-link" href="login.php">Login</a>
                <a class="nav-link active" href="register.php">Register</a>
            </div>
        </nav>
    </header>

    <main class="container main-content">
        <div class="auth-container">
            <h1 class="page-title" style="font-size: 28px; margin-bottom: 24px; text-align: center;">Register</h1>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <form method="POST" action="register.php">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>
                <button type="submit" class="btn-submit">Create Account</button>
            </form>
            
            <div class="auth-links">
                Already have an account? <a href="login.php">Login here</a>
            </div>
        </div>
    </main>
</body>
</html>