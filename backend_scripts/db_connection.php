<?php
// db_connection.php

$host = "localhost"; 
$user = "YOUR_DATABASE_USER";      // Placeholder
$pass = "YOUR_DATABASE_PASSWORD";  // Placeholder
$db   = "evalock_db";              // Placeholder

$conn = new mysqli($host, $user, $pass, $db);
if ($connect->connect_error) {
    // Return error as JSON so the app doesn't crash silently
    die(json_encode(["error" => "Connection Failed: " . $connect->connect_error]));
}

// Set charset to handle special characters (if any)
$connect->set_charset("utf8");
?>