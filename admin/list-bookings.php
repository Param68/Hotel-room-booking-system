<?php
include "admin-header.php";

include "../config/connection.php";

$result = mysqli_query($conn, "SELECT * FROM bookings");
?>

<h3>Bookings</h3>

<table>
<tr>
    <th>ID</th>
    <th>Status</th>
    <th>Check-in</th>
    <th>Check-out</th>
</tr>

<?php while ($b = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $b['booking_id']; ?></td>
    <td><?= $b['booking_status']; ?></td>
    <td><?= $b['check_in_date']; ?></td>
    <td><?= $b['check_out_date']; ?></td>
</tr>
<?php } ?>
</table>

<?php include "admin-footer.php"; ?>