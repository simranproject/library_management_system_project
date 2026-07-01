<?php
$servername = "localhost";  // Your database server (usually "localhost" for XAMPP)
$username = "root";         // Database username (default in XAMPP is "root")
$password = "";      // Your MySQL password
$dbname = "my_database";    // Your actual database name

// Create a connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
?>
