<?php 
include "staff-header.php"; 
include "../config/connection.php";

// Available Rooms
$available_rooms = mysqli_fetch_assoc(mysqli_query($conn, 
"SELECT COUNT(*) AS total FROM rooms WHERE status='available'"))['total'];

// Today Check-ins
$today_checkin = mysqli_fetch_assoc(mysqli_query($conn, 
"SELECT COUNT(*) AS total FROM bookings WHERE check_in_date = CURDATE()"))['total'];

// Today Check-outs
$today_checkout = mysqli_fetch_assoc(mysqli_query($conn, 
"SELECT COUNT(*) AS total FROM bookings WHERE check_out_date = CURDATE()"))['total'];

// Total Bookings
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn, 
"SELECT COUNT(*) AS total FROM bookings"))['total'];

// Pending Payments
$pending_payments = mysqli_fetch_assoc(mysqli_query($conn, 
"SELECT COUNT(*) AS total FROM payments WHERE payment_status='pending'"))['total'];
?>

<h2>👨‍💼 Staff Dashboard</h2>

<div style="display:flex; flex-wrap:wrap; gap:20px;">

    <div style="background:#4CAF50;color:white;padding:20px;width:200px;">
        <h3>Available Rooms</h3>
        <p><?php echo $available_rooms; ?></p>
    </div>

    <div style="background:#2196F3;color:white;padding:20px;width:200px;">
        <h3>Today's Check-In</h3>
        <p><?php echo $today_checkin; ?></p>
    </div>

    <div style="background:#FF9800;color:white;padding:20px;width:200px;">
        <h3>Today's Check-Out</h3>
        <p><?php echo $today_checkout; ?></p>
    </div>

    <div style="background:#9C27B0;color:white;padding:20px;width:200px;">
        <h3>Total Bookings</h3>
        <p><?php echo $total_bookings; ?></p>
    </div>

    <div style="background:#f44336;color:white;padding:20px;width:200px;">
        <h3>Pending Payments</h3>
        <p><?php echo $pending_payments; ?></p>
    </div>

</div>

<br>

<h3>⚡ Quick Actions</h3>

<div style="display:flex; gap:15px; flex-wrap:wrap;">

    <a href="rooms.php" style="padding:10px 20px; background:#607D8B; color:white; text-decoration:none;">Check Rooms</a>

    <a href="new-booking.php" style="padding:10px 20px; background:#4CAF50; color:white; text-decoration:none;">New Booking</a>

    <a href="booking-list.php" style="padding:10px 20px; background:#2196F3; color:white; text-decoration:none;">Manage Booking</a>

    <a href="billing.php" style="padding:10px 20px; background:#FF9800; color:white; text-decoration:none;">Billing</a>

</div>

<?php include "staff-footer.php"; ?>