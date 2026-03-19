<?php
include "../config/connection.php";

// Check if ID is set
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid request!");
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// Get room_id before deleting
$result = mysqli_query($conn, "SELECT room_id FROM bookings WHERE booking_id='$id'");

if (!$result || mysqli_num_rows($result) == 0) {
    die("Booking not found!");
}

$room = mysqli_fetch_assoc($result);

// Delete booking
$delete = mysqli_query($conn, "DELETE FROM bookings WHERE booking_id='$id'");

if (!$delete) {
    die("Delete failed: " . mysqli_error($conn));
}

// Update room status only if room exists
if (!empty($room['room_id'])) {
    $update = mysqli_query($conn, "
        UPDATE rooms 
        SET status='available'
        WHERE room_id='{$room['room_id']}'
    ");

    if (!$update) {
        die("Room update failed: " . mysqli_error($conn));
    }
}

// Redirect
header("Location: bookings.php");
exit;
?>