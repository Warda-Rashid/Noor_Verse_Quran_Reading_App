<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$servername = "localhost";
$username = "root";     // XAMPP default username
$password = "";         
$dbname = "quran_app";  

// 2. Connection create 
$conn = new mysqli($servername, $username, $password, $dbname);

// 3. Connection check 
if ($conn->connect_error) {
    die("<div style='color: red; font-weight: bold; padding: 20px; background: #FFF0F2;'>Database Connection Failed: " . $conn->connect_error . "</div>");
}

// Database connection successful!
?>