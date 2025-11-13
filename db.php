<?php
$host = "localhost";
$user = "root";      // XAMPP default
$pass = "";          // XAMPP default password is empty
$db   = "lab8db";   // the database you created

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
