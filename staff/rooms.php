<?php 
include "staff-header.php"; 
include "../config/connection.php";

// ADD ROOM
if (isset($_POST['add_room'])) {
    $number = $_POST['room_number'];
    $type = $_POST['room_type'];
    $price = $_POST['price'];
    $capacity = $_POST['capacity'];

    mysqli_query($conn, "INSERT INTO rooms (room_number, room_type, price_per_night, capacity) 
    VALUES ('$number','$type','$price','$capacity')");
}

// DELETE ROOM
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM rooms WHERE room_id=$id");
}

// FETCH ROOMS
$result = mysqli_query($conn, "SELECT * FROM rooms");
?>

<h2>🏨 Rooms Management</h2>

<!-- ADD ROOM FORM -->
<form method="POST" style="margin-bottom:20px;">
    <input type="text" name="room_number" placeholder="Room Number" required>
    <input type="text" name="room_type" placeholder="Room Type" required>
    <input type="number" name="price" placeholder="Price" required>
    <input type="number" name="capacity" placeholder="Capacity" required>
    <button type="submit" name="add_room">Add Room</button>
</form>

<!-- ROOM TABLE -->
<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Room No</th>
        <th>Type</th>
        <th>Price</th>
        <th>Capacity</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['room_id']; ?></td>
        <td><?php echo $row['room_number']; ?></td>
        <td><?php echo $row['room_type']; ?></td>
        <td>₹<?php echo $row['price_per_night']; ?></td>
        <td><?php echo $row['capacity']; ?></td>
        <td><?php echo $row['status']; ?></td>
        <td>
    <a href="edit-room.php?id=<?php echo $row['room_id']; ?>">Edit</a> | 
    <a href="?delete=<?php echo $row['room_id']; ?>" 
       onclick="return confirm('Delete this room?')">Delete</a>
</td>
    </tr>
    <?php } ?>

</table>

<?php include "staff-footer.php"; ?>