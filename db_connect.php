<?php
$servername = "192.168.0.100";
$username = "mypawpla_pawplay_toys";
$password = "BsdDaCVXpu6pYCpvPeHv";
$dbname = "mypawpla_pawplay_toys";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {

    error_log("Database connection failed: " . $conn->connect_error, 3, __DIR__ . '/logs/db_errors.log');

    die("Failed to connect to the database. Please try again later.");
}
?>

