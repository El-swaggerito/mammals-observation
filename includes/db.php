<?php
/**
 * DATABASE CONNECTION UTILITY
 * 
 * This file provides a reusable database connection function using PDO (PHP Data Objects).
 * PDO is the modern PHP standard for database access because it:
 * 1. Supports prepared statements to prevent SQL injection attacks
 * 2. Works with multiple database types (MySQL, PostgreSQL, SQLite, etc.)
 * 3. Provides consistent error handling through exceptions
 * 
 * The connectDB() function returns a PDO instance that can be used throughout the application.
 */

// Load database credentials from the separate configuration file
require_once 'config.php';

/**
 * Creates and returns a PDO database connection object.
 * 
 * This function builds a Data Source Name (DSN) string containing all connection
 * parameters, then creates a new PDO instance. It configures PDO to throw exceptions
 * on errors, which allows the application to handle database errors gracefully.
 * 
 * @return PDO A connected PDO instance ready for database operations
 * @throws PDOException If the database connection fails
 */
function connectDB() {
    // Import the database credentials from the global scope (defined in config.php)
    global $host, $dbname, $username, $password, $port;

    try {
        // Build the Data Source Name (DSN) string required by PDO
        // Format: mysql:host=localhost;port=8889;dbname=scottish_mammals;charset=utf8mb4
        $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
        
        // Create a new PDO instance with the DSN and credentials
        $pdo = new PDO($dsn, $username, $password);

        // Configure PDO to throw exceptions when database errors occur
        // This is essential for security as it prevents exposing sensitive error details
        // and allows the application to handle errors gracefully
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Return the connected PDO instance for use by other parts of the application
        return $pdo;

    } catch (PDOException $e) {
        // If the connection fails, terminate the script and display an error message
        // In a production environment, you would log this error rather than display it
        die("Database connection failed: " . $e->getMessage());
    }
}
?>