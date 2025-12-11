<?php

// Database configuration
$servername = "localhost"; // Usually "localhost" if XAMPP is running
$username = "root";        // Default XAMPP username
$password = "jayasurya2005";            // Default XAMPP password (often empty)
$dbname = "carwash_db"; // **<< CHANGE THIS to your actual database name!**

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // If the connection fails, stop the script and display the error
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Display a success message for testing, remove later
// echo "Database connected successfully!";

?>