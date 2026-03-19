<?php
include "staff-header.php";
include "../config/connection.php";

if (isset($_POST['checkin'])) {
    mysqli_query($conn,
        "UPDATE bookings SET booking_status='checked_in'
         WHERE booking_id='$_POST[id]'"
    );
    echo "<p>Guest Checked In</p>";
}
?>

<h3>Check In</h3>

<form method="post">
    <input name="id" placeholder="Booking ID" required>
    <button name="checkin">Check In</button>
</form>

<?php include "staff-footer.php"; ?>