<?php
include "admin-header.php";
include "../config/connection.php";

if (isset($_POST['save'])) {
    mysqli_query($conn,
        "INSERT INTO rooms (room_number, room_type, price_per_night, capacity)
         VALUES ('$_POST[number]', '$_POST[type]', '$_POST[price]', '$_POST[capacity]')"
    );
    header("Location: list-rooms.php");
}
?>

<h3>Add Room</h3>

<form method="post">
    <input name="number" placeholder="Room Number" required><br><br>
    <input name="type" placeholder="Room Type" required><br><br>
    <input name="price" placeholder="Price" required><br><br>
    <input name="capacity" placeholder="Capacity" required><br><br>
    <button name="save">Save</button>
</form>

<?php include "admin-footer.php"; ?>