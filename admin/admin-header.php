<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="admin-style.css">
</head>
<body>
<h2>Admin Panel</h2>
<hr>
<nav>
    <a href="admin-dashboard.php">Home</a> |
    <a href="list-rooms.php">Rooms</a> |
    <a href="list-staff.php">Staff</a> |
    <a href="list-bookings.php">Bookings</a> |
    <a href="reports.php">Reports</a> |
    <a href="profile.php">Profile</a> |
    <a href="logout.php">Logout</a>
</nav>
<hr>