<?php
/**
 * DATABASE CONFIGURATION
 * 
 * This file stores the database connection credentials separately from the main code.
 * Keeping credentials in a dedicated config file is a security best practice
 * that makes it easier to update connection settings without modifying logic.
 * 
 * These values connect to the MySQL database via MAMP on the default port.
 */

// Database server hostname - typically 'localhost' for local development
$host = 'localhost';

// Name of the database containing the mammal observations and species data
$dbname = 'scottish_mammals';

// Database username - 'root' is the default for MAMP installations
$username = 'root';

// Database password - 'root' matches the default MAMP configuration
$password = 'root';

// MySQL port number - 8889 is the default port used by MAMP (standard MySQL uses 3306)
$port = '8889';
?>