<?php
include "admin-header.php";
include "../config/connection.php";

/* Validate booking id */
if (!isset($_GET['id'])) {
    header("Location: list-bookings.php");
    exit;
}

$booking_id = $_GET['id'];

/* Fetch booking + customer + room */
$data = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT 
        b.booking_id,
        b.check_in_date,
        b.check_out_date,
        b.booking_status,
        b.room_id,
        c.full_name AS customer_name,
        r.room_number,
        r.price_per_night,
        DATEDIFF(b.check_out_date, b.check_in_date) AS days
     FROM bookings b
     JOIN customers c ON b.customer_id = c.customer_id
     JOIN rooms r ON b.room_id = r.room_id
     WHERE b.booking_id='$booking_id'"
));

/* Calculate bill */
$days  = max(1, $data['days']);
$total = $days * $data['price_per_night'];

/* Check payment status */
$pay = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT payment_status FROM payments WHERE booking_id='$booking_id'"
));

$payment_done = ($pay && $pay['payment_status'] == 'paid');

/* Handle payment */
if (isset($_POST['pay'])) {

    mysqli_query($conn,
        "INSERT INTO payments (booking_id, amount, payment_method, payment_status)
         VALUES ('$booking_id','$total','cash','paid')"
    );

    $payment_done = true;
    echo "<div class='success'>Payment successful</div>";
}

/* Handle checkout */
if (isset($_POST['checkout']) && $payment_done) {

    // Update booking
    mysqli_query($conn,
        "UPDATE bookings 
         SET booking_status='checked_out'
         WHERE booking_id='$booking_id'"
    );

    // Make room available
    mysqli_query($conn,
        "UPDATE rooms 
         SET status='available'
         WHERE room_id='{$data['room_id']}'"
    );

    echo "<div class='success'>Guest checked out. Room is now available.</div>";
}
?>

<h3>Edit Booking</h3>

<form class="card" method="post">

    <label>Customer Name</label>
    <input type="text" value="<?= $data['customer_name']; ?>" readonly>

    <label>Room Number</label>
    <input type="text" value="Room <?= $data['room_number']; ?>" readonly>

    <label>Stay Duration</label>
    <input type="text" value="<?= $days; ?> day(s)" readonly>

    <label>Total Bill</label>
    <input type="text" value="₹<?= $total; ?>" readonly>

    <?php if (!$payment_done) { ?>
        <button type="submit" name="pay">Pay Bill</button>
    <?php } else { ?>
        <p style="color:green;font-weight:600;">Payment Completed</p>
    <?php } ?>

    <?php if ($payment_done && $data['booking_status'] != 'checked_out') { ?>
        <button type="submit" name="checkout">Checkout Guest</button>
    <?php } ?>

</form>

<?php include "admin-footer.php"; ?>