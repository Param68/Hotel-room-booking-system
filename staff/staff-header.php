<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'staff') {
    header("Location: ../create-booking.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Staff Panel</title>
    <link rel="stylesheet" href="staff-style.css">
</head>
<body>

<h2>Staff Panel</h2>
<hr>
<nav>
    <a href="staff-dashboard.php">Home</a> |
    <a href="check-availability.php">Availability</a> |
    <a href="new-booking.php">New Booking</a> |
    <a href="list-bookings.php">Bookings</a> |
    <a href="billing.php">Billing</a> |
    <a href="profile.php">Profile</a> |
    <a href="logout.php">Logout</a>
</nav>
<hr>