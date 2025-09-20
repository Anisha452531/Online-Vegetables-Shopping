<?php
// db.php - Database connection

$servername = "localhost";
$username = "root";     // Change if you have a different username
$password = "";         // Change if you have password for MySQL
$dbname = "greengrab_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
