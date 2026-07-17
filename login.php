<?php
/**
 * USER LOGIN PAGE
 * 
 * This page handles user authentication by verifying credentials against the database.
 * It demonstrates secure login practices including password verification, session management,
 * and protection against common authentication vulnerabilities.
 * 
 * Key features demonstrated:
 * - Form input sanitization and validation
 * - Database credential verification using password_verify()
 * - PHP session creation upon successful authentication
 * - Secure password handling (no plaintext storage)
 * - Redirect after login to prevent form resubmission
 * - Error handling for invalid credentials
 * 
 * Security measures:
 * - Passwords are verified using password_verify() against bcrypt hashes
 * - Prepared statements prevent SQL injection during credential lookup
 * - Sessions are used to maintain authenticated state across pages
 * - Generic error messages prevent user enumeration attacks
 * - Already authenticated users are redirected away from login page
 */

// Load database connection utility for credential verification
require_once 'includes/db.php';

// Load authentication utilities for session management and login checks
require_once 'includes/auth.php';

// =============================================================================
// REDIRECT IF ALREADY AUTHENTICATED
// =============================================================================

// Check if the user is already logged in using the is_logged_in() helper
// If they are, there's no reason to show them the login page again
if (is_logged_in()) {
    // Redirect to the home page (index.php)
    header("Location: index.php");
    // Always call exit after a header redirect to stop script execution
    exit();
}

// =============================================================================
// INITIALIZE DATABASE AND ERROR VARIABLES
// =============================================================================

// Establish database connection for credential verification
$pdo = connectDB();

// Initialize error message variable for displaying login failures
$error = '';

// =============================================================================
// LOGIN FORM SUBMISSION HANDLING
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
    
    // Retrieve the password from the form (no trimming as whitespace might be intentional)
    // If not set, default to empty string
    $password = $_POST['password'] ?? '';
    
    // -------------------------------------------------------------------------
    // VALIDATE INPUT PRESENCE
    // -------------------------------------------------------------------------
    
    // Check that both username and password fields were filled in
    // This prevents unnecessary database queries for incomplete submissions
    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        // -------------------------------------------------------------------------
        // DATABASE CREDENTIAL LOOKUP
        // -------------------------------------------------------------------------
        
        // Prepare a SELECT statement to find the user by username
        // We retrieve the id, username, password_hash (for verification), and role
        // Using a prepared statement prevents SQL injection
        $stmt = $pdo->prepare("SELECT id, username, password_hash, role FROM users WHERE username = ?");
        
        // Execute the prepared statement with the provided username
        $stmt->execute([$username]);
        
        // Fetch the user record as an associative array
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // -------------------------------------------------------------------------
        // PASSWORD VERIFICATION AND SESSION CREATION
        // -------------------------------------------------------------------------
        
        // Check if a user was found AND if the password matches the stored hash
        // password_verify() securely compares the plaintext password to the bcrypt hash
        // This timing-attack safe comparison prevents information leakage
        if ($user && password_verify($password, $user['password_hash'])) {
            
            // -----------------------------------------------------------------
            // LOGIN SUCCESSFUL - CREATE USER SESSION
            // -----------------------------------------------------------------
            
            // Store the user's ID in the session for identification across pages
            $_SESSION['user_id'] = $user['id'];
            
            // Store the username in the session for personalized greetings/display
            $_SESSION['username'] = $user['username'];
            
            // Store the user's role in the session for permission checking
            $_SESSION['role'] = $user['role'];
            
            // Redirect to the home page after successful login
            // This prevents form resubmission if the user refreshes the page
            header("Location: index.php");
            
            // Terminate script execution after redirect header
            exit();
            
        } else {
            // -----------------------------------------------------------------
            // LOGIN FAILED - INVALID CREDENTIALS
            // -----------------------------------------------------------------
            
            // Display a generic error message (don't reveal which field was wrong)
            // This prevents user enumeration attacks where attackers can determine
            // if a username exists by checking different error messages
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Login | Scottish Mammal Observations</title>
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
                <a class="nav-link active" href="login.php">Login</a>
                <a class="nav-link" href="register.php">Register</a>
            </div>
        </nav>
    </header>

    <main class="container main-content">
        <div class="auth-container">
            <h1 class="page-title" style="font-size: 28px; margin-bottom: 24px; text-align: center;">Login</h1>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>
                <button type="submit" class="btn-submit">Login</button>
            </form>
            
            <div class="auth-links">
                Don't have an account? <a href="register.php">Register here</a>
            </div>
        </div>
    </main>
</body>
</html>