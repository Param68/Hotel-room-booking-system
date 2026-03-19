<?php
include "staff-header.php";
include "../config/connection.php";

$result = mysqli_query($conn, "SELECT * FROM rooms WHERE status='available'");
?>

<h3>Available Rooms</h3>

<table>
<tr>
    <th>Room No</th>
    <th>Type</th>
    <th>Price</th>
</tr>

<?php while ($r = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $r['room_number']; ?></td>
    <td><?= $r['room_type']; ?></td>
    <td><?= $r['price_per_night']; ?></td>
</tr>
<?php } ?>
</table>

<?php include "staff-footer.php"; ?>