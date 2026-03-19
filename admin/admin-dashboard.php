<?php 
include "admin-header.php"; 
include "../config/connection.php";

// Total Customers
$customers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM customers"))['total'];

// Total Users (Active)
$users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE status='active'"))['total'];

// Total Bookings
$bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings"))['total'];

// Checked-in Guests
$checked_in = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings WHERE booking_status='checked_in'"))['total'];

// Checked-out Guests
$checked_out = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings WHERE booking_status='checked_out'"))['total'];

// Available Rooms
$available_rooms = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM rooms WHERE status='available'"))['total'];

?>

<h2>📊 Admin Dashboard</h2>

<div style="display:flex; flex-wrap:wrap; gap:20px;">

    <div style="background:#4CAF50;color:white;padding:20px;width:200px;">
        <h3>Total Customers</h3>
        <p><?php echo $customers; ?></p>
    </div>

    <div style="background:#2196F3;color:white;padding:20px;width:200px;">
        <h3>Active Users</h3>
        <p><?php echo $users; ?></p>
    </div>

    <div style="background:#FF9800;color:white;padding:20px;width:200px;">
        <h3>Total Bookings</h3>
        <p><?php echo $bookings; ?></p>
    </div>

    <div style="background:#9C27B0;color:white;padding:20px;width:200px;">
        <h3>Checked In</h3>
        <p><?php echo $checked_in; ?></p>
    </div>

    <div style="background:#f44336;color:white;padding:20px;width:200px;">
        <h3>Checked Out</h3>
        <p><?php echo $checked_out; ?></p>
    </div>

    <div style="background:#607D8B;color:white;padding:20px;width:200px;">
        <h3>Available Rooms</h3>
        <p><?php echo $available_rooms; ?></p>
    </div>

</div>

<?php include "admin-footer.php"; ?>