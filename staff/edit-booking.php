<?php
include "staff-header.php";
include "../config/connection.php";

$id = $_GET['id'];

// Fetch booking
$booking = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM bookings WHERE booking_id='$id'")
);

// Fetch rooms
$rooms = mysqli_query($conn, "SELECT * FROM rooms");

// Update booking
if (isset($_POST['update'])) {
    $room_id = $_POST['room_id'];
    $check_in = $_POST['check_in_date'];
    $check_out = $_POST['check_out_date'];
    $status = $_POST['booking_status'];

    mysqli_query($conn, "
        UPDATE bookings SET
        room_id='$room_id',
        check_in_date='$check_in',
        check_out_date='$check_out',
        booking_status='$status'
        WHERE booking_id='$id'
    ");

    header("Location: list-bookings.php");
    exit;
}
?>

<h3>Edit Booking</h3>

<form method="post">
    <label>Room</label><br>
    <select name="room_id" required>
        <?php while ($r = mysqli_fetch_assoc($rooms)) { ?>
            <option value="<?= $r['room_id']; ?>"
                <?= ($r['room_id'] == $booking['room_id']) ? 'selected' : ''; ?>>
                <?= $r['room_number']; ?> - <?= $r['room_type']; ?>
            </option>
        <?php } ?>
    </select><br><br>

    <label>Check-in Date</label><br>
    <input type="date" name="check_in_date" value="<?= $booking['check_in_date']; ?>" required><br><br>

    <label>Check-out Date</label><br>
    <input type="date" name="check_out_date" value="<?= $booking['check_out_date']; ?>" required><br><br>

    <label>Status</label><br>
    <select name="booking_status">
        <option value="reserved" <?= ($booking['booking_status']=='reserved')?'selected':''; ?>>Reserved</option>
        <option value="checked_in" <?= ($booking['booking_status']=='checked_in')?'selected':''; ?>>Checked In</option>
        <option value="checked_out" <?= ($booking['booking_status']=='checked_out')?'selected':''; ?>>Checked Out</option>
        <option value="cancelled" <?= ($booking['booking_status']=='cancelled')?'selected':''; ?>>Cancelled</option>
    </select><br><br>

    <button type="submit" name="update">Update Booking</button>
</form>

<?php include("../admin/admin-footer.php"); ?>