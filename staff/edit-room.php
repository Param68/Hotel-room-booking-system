<?php 
include "staff-header.php"; 
include "../config/connection.php";

// GET ROOM ID
$id = $_GET['id'];

// FETCH ROOM DATA
$result = mysqli_query($conn, "SELECT * FROM rooms WHERE room_id=$id");
$row = mysqli_fetch_assoc($result);

// UPDATE ROOM
if (isset($_POST['update_room'])) {
    $number = $_POST['room_number'];
    $type = $_POST['room_type'];
    $price = $_POST['price'];
    $capacity = $_POST['capacity'];
    $status = $_POST['status'];

    mysqli_query($conn, "UPDATE rooms SET 
        room_number='$number',
        room_type='$type',
        price_per_night='$price',
        capacity='$capacity',
        status='$status'
        WHERE room_id=$id");

    echo "<script>alert('Room Updated Successfully'); window.location='rooms.php';</script>";
}
?>

<h2>✏️ Edit Room</h2>

<form method="POST">
    <input type="text" name="room_number" value="<?php echo $row['room_number']; ?>" required><br><br>

    <input type="text" name="room_type" value="<?php echo $row['room_type']; ?>" required><br><br>

    <input type="number" name="price" value="<?php echo $row['price_per_night']; ?>" required><br><br>

    <input type="number" name="capacity" value="<?php echo $row['capacity']; ?>" required><br><br>

    <select name="status">
        <option value="available" <?php if($row['status']=='available') echo 'selected'; ?>>Available</option>
        <option value="booked" <?php if($row['status']=='booked') echo 'selected'; ?>>Booked</option>
        <option value="cleaning" <?php if($row['status']=='cleaning') echo 'selected'; ?>>Cleaning</option>
    </select><br><br>

    <button type="submit" name="update_room">Update Room</button>
</form>

<?php include "staff-footer.php"; ?>