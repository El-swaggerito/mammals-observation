<?php
/**
 * DATABASE CONNECTION UTILITY
 * 
 * This file contains the function to establish a connection to the MySQL database
 * using the PDO (PHP Data Objects) extension.
 */

require_once 'config.php';

/**
 * connectDB
 * Creates and returns a PDO connection object.
 */
function connectDB() {
    // Access global configuration variables from config.php
    global $host, $dbname, $username, $password, $port;

    try {
        // Create a new PDO instance with the DSN (Data Source Name)
        $pdo = new PDO(
            "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
            $username,
            $password
        );

        // Configure PDO to throw exceptions on database errors
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        return $pdo;

    } catch (PDOException $e) {
        // If the connection fails, stop the script and display the error
        die("Database connection failed: " . $e->getMessage());
    }
}
?>