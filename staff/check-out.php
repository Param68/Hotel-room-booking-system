<?php
include "staff-header.php";
include "../config/connection.php";

/* Fetch ONLY PAID & checked-in bookings */
$bookings = mysqli_query($conn,
    "SELECT 
        b.booking_id,
        c.full_name,
        r.room_number,
        r.room_id
     FROM bookings b
     JOIN customers c ON b.customer_id = c.customer_id
     JOIN rooms r ON b.room_id = r.room_id
     JOIN payments p ON b.booking_id = p.booking_id
     WHERE b.booking_status = 'checked_in'
       AND p.payment_status = 'paid'"
);

/* Checkout logic */
if (isset($_POST['checkout'])) {

    $booking_id = $_POST['booking_id'];
    $room_id    = $_POST['room_id'];

    // Update booking
    mysqli_query($conn,
        "UPDATE bookings
         SET booking_status='checked_out'
         WHERE booking_id='$booking_id'"
    );

    // Make room available again
    mysqli_query($conn,
        "UPDATE rooms
         SET status='available'
         WHERE room_id='$room_id'"
    );

    echo "<div class='success'>Guest checked out. Room is now available.</div>";
}
?>

<h3>Check-Out Guest</h3>

<form method="post" class="card">

    <label>Select Paid Guest</label>
    <select required onchange="setData(this)">
        <option value="">-- Select Guest --</option>
        <?php while ($b = mysqli_fetch_assoc($bookings)) { ?>
            <option value="<?= $b['booking_id']; ?>|<?= $b['room_id']; ?>">
                <?= $b['full_name']; ?> | Room <?= $b['room_number']; ?>
            </option>
        <?php } ?>
    </select>

    <input type="hidden" name="booking_id" id="booking_id">
    <input type="hidden" name="room_id" id="room_id">

    <button type="submit" name="checkout">Checkout Guest</button>
</form>

<script>
function setData(val) {
    let d = val.split("|");
    document.getElementById("booking_id").value = d[0];
    document.getElementById("room_id").value = d[1];
}
</script>

<?php include "staff-footer.php"; ?>