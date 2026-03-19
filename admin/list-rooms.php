<?php
include "admin-header.php";
include "../config/connection.php";

$result = mysqli_query($conn, "SELECT * FROM rooms");
?>

<h3>Room List</h3>
<a href="add-room.php">Add Room</a>

<table>
<tr>
    <th>Room No</th>
    <th>Type</th>
    <th>Price</th>
    <th>Status</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['room_number']; ?></td>
    <td><?= $row['room_type']; ?></td>
    <td><?= $row['price_per_night']; ?></td>
    <td><?= $row['status']; ?></td>
</tr>
<?php } ?>
</table>

<?php include "admin-footer.php"; ?>