<?php
$servername = "localhost";  // Database server (usually 'localhost')
$username = "root";         // Database username (change it to your username if necessary)
$password = "";             // Database password (change it if necessary)
$dbname = "furnihavendb";  // The name of your database

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Set the charset to UTF-8 to avoid character encoding issues
$conn->set_charset("utf8");

?>
