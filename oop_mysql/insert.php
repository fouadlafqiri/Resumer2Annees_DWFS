<?php
require_once 'connect.php';

if (isset($_POST['name'], $_POST['email'], $_POST['password'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // secure password

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
    
    if ($conn->query($sql)) {
        echo "✅ User added successfully!";
    } else {
        echo "❌ Error: " . $conn->error;
    }
} else {
    echo "❌ Missing fields!";
}
