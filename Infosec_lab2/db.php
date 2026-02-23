<?php
// Secure DB connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "infosec_lab";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Use UTF-8
$conn->set_charset("utf8mb4");
?>