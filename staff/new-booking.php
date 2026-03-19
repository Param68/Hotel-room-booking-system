<?php
include "staff-header.php";
include "../config/connection.php";

/* Fetch available rooms */
$rooms = mysqli_query($conn, "SELECT room_id, room_number FROM rooms WHERE status='available'");

if (isset($_POST['book'])) {

    // Insert customer
    mysqli_query($conn,
        "INSERT INTO customers (full_name, phone)
         VALUES ('$_POST[name]', '$_POST[phone]')"
    );

    $customer_id = mysqli_insert_id($conn);

    // Insert booking
    mysqli_query($conn,
        "INSERT INTO bookings
        (customer_id, room_id, check_in_date, check_out_date, total_days, booked_by)
        VALUES
        ('$customer_id','$_POST[room_id]','$_POST[check_in]','$_POST[check_out]',1,'$_SESSION[user_id]')"
    );

    // Update room status
    mysqli_query($conn,
        "UPDATE rooms SET status='booked' WHERE room_id='$_POST[room_id]'"
    );

    echo "<p style='color:green;'>Booking Successful</p>";
}
?>

<h3>New Booking</h3>

<form method="post">
    <input name="name" placeholder="Customer Name" required><br><br>
    <input name="phone" placeholder="Phone" required><br><br>

    <select name="room_id" required>
        <option value="">Select Room</option>
        <?php while ($r = mysqli_fetch_assoc($rooms)) { ?>
            <option value="<?= $r['room_id']; ?>">
                Room <?= $r['room_number']; ?>
            </option>
        <?php } ?>
    </select><br><br>

    <input type="date" name="check_in" required><br><br>
    <input type="date" name="check_out" required><br><br>

    <button name="book">Book Room</button>
</form>

<?php include "staff-footer.php"; ?>