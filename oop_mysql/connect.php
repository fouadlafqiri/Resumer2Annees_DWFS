<?php
$host = "localhost";     // XAMPP runs on localhost
$user = "root";          // default user
$password = "";          // default has no password
$database = "project_stage";  // put your database name here

// Create connection
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}
echo "✅ Connected successfully!";
?>
