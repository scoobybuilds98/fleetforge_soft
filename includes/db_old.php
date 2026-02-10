<?php
// OLD global $conn kept for legacy support
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fleetforge";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// NEW function-based approach for modular APIs
function getDatabaseConnection() {
    global $conn;
    return $conn;
}
