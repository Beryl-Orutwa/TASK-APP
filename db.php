<?php
// Database connection for Task App
$servername = "localhost";
$username = "root";
$password = "1234";
$dbname = "tasks";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>