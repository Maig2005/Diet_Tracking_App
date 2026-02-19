<?php
$servername = "localhost";
$username = "root"; // Keep this unless changed
$password = "2005"; // Your MySQL password
$dbname = "diet_tracking"; // Use your actual database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
