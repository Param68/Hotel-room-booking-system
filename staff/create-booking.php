<?php
include "staff-header.php";
include "../config/connection.php";

/* Fetch available rooms */
$rooms = mysqli_query($conn,
    "SELECT room_id, room_number 
     FROM rooms 
     WHERE status='available'"
);

/* Handle booking */
if (isset($_POST['book'])) {

    $name      = $_POST['name'];
    $phone     = $_POST['phone'];
    $room_id   = $_POST['room_id'];
    $check_in  = $_POST['check_in'];
    $check_out = $_POST['check_out'];

    // Insert customer
    mysqli_query($conn,
        "INSERT INTO customers (full_name, phone)
         VALUES ('$name', '$phone')"
    );

    $customer_id = mysqli_insert_id($conn);

    // Calculate total days
    $days = (strtotime($check_out) - strtotime($check_in)) / (60 * 60 * 24);
    $days = max(1, $days);

    // Insert booking
    mysqli_query($conn,
        "INSERT INTO bookings
        (customer_id, room_id, check_in_date, check_out_date, total_days, booking_status, booked_by)
        VALUES
        ('$customer_id','$room_id','$check_in','$check_out','$days','checked_in','$_SESSION[user_id]')"
    );

    // Update room status
    mysqli_query($conn,
        "UPDATE rooms SET status='booked' WHERE room_id='$room_id'"
    );

    echo "<div class='success'>Booking created and guest checked-in successfully</div>";
}
?>

<h3>Create Booking</h3>

<form method="post" class="card">

    <label>Guest Name</label>
    <input type="text" name="name" placeholder="Enter guest name" required>

    <label>Phone Number</label>
    <input type="text" name="phone" placeholder="Enter phone number" required>

    <label>Select Room</label>
    <select name="room_id" required>
        <option value="">-- Select Available Room --</option>
        <?php while ($r = mysqli_fetch_assoc($rooms)) { ?>
            <option value="<?= $r['room_id']; ?>">
                Room <?= $r['room_number']; ?>
            </option>
        <?php } ?>
    </select>

    <label>Check-In Date</label>
    <input type="date" name="check_in" required>

    <label>Check-Out Date</label>
    <input type="date" name="check_out" required>

    <button type="submit" name="book">Create Booking</button>
</form>

<?php include "staff-footer.php"; ?>