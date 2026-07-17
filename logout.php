<?php
/**
 * USER LOGOUT
 */
require_once 'includes/auth.php';

// Destroy the session to log out the user
session_destroy();
$_SESSION = [];

// Redirect to the homepage
header("Location: index.php");
exit();
?>