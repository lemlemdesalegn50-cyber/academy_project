<?php
/**
 * db_config.php
 * Configuration details for the database connection.
 * NOTE: In a real environment, NEVER hardcode credentials directly in the file.
 * Use environment variables for production security.
 */

define('DB_HOST', 'localhost');  // Use 'localhost' if the database is on the same server
define('DB_USER', 'school_user'); // Your database username (from cPanel)
define('DB_PASS', 'P@sswOrd123'); // Your database password (from cPanel)
define('DB_NAME', 'school_db');  // The name of the database

// Function to establish a secure database connection
function connectDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        // Log the error securely and display a generic message
        error_log("Database Connection Failed: " . $conn->connect_error);
        die("System is currently unavailable. Please try again later.");
    }
    
    return $conn;
}

// Start the session for tracking user login status
session_start();
?>