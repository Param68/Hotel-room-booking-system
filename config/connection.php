<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "hotel_db";   // change if your database name is different

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>