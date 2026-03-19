<?php
include "staff-header.php";
include "../config/connection.php";

/*
 Fetch:
 - checked-in bookings
 - not yet paid
*/
$bookings = mysqli_query($conn,
    "SELECT 
        b.booking_id,
        c.full_name,
        r.room_number,
        r.price_per_night,
        DATEDIFF(b.check_out_date, b.check_in_date) AS total_days
     FROM bookings b
     JOIN customers c ON b.customer_id = c.customer_id
     JOIN rooms r ON b.room_id = r.room_id
     LEFT JOIN payments p ON b.booking_id = p.booking_id
     WHERE b.booking_status = 'checked_in'
       AND (p.payment_status IS NULL OR p.payment_status != 'paid')"
);

/* Handle payment */
if (isset($_POST['pay'])) {

    $booking_id = $_POST['booking_id'];
    $amount     = $_POST['amount'];
    $method     = $_POST['method'];

    mysqli_query($conn,
        "INSERT INTO payments (booking_id, amount, payment_method, payment_status)
         VALUES ('$booking_id','$amount','$method','paid')"
    );

    echo "<div class='success'>Payment completed successfully</div>";
}
?>

<h3>Billing Panel</h3>

<form method="post" class="card">

    <label>Select Guest (Booking)</label>
    <select name="booking_id" required onchange="setAmount(this)">
        <option value="">-- Select Booking --</option>

        <?php while ($b = mysqli_fetch_assoc($bookings)) {
            $days  = max(1, $b['total_days']);
            $total = $days * $b['price_per_night'];
        ?>
            <option 
                value="<?= $b['booking_id']; ?>"
                data-amount="<?= $total; ?>">
                Booking #<?= $b['booking_id']; ?> |
                <?= $b['full_name']; ?> |
                Room <?= $b['room_number']; ?> |
                <?= $days; ?> day(s)
            </option>
        <?php } ?>
    </select>

    <input 
        type="number" 
        name="amount" 
        id="amount" 
        placeholder="Total Amount" 
        readonly 
        required
    >

    <select name="method" required>
        <option value="">-- Payment Method --</option>
        <option value="cash">Cash</option>
        <option value="card">Card</option>
        <option value="upi">UPI</option>
    </select>

    <button type="submit" name="pay">Confirm Payment</button>
</form>

<script>
function setAmount(sel) {
    let amt = sel.options[sel.selectedIndex].getAttribute("data-amount");
    document.getElementById("amount").value = amt ? amt : "";
}
</script>

<?php include "staff-footer.php"; ?>