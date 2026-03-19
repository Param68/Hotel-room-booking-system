<?php
include "admin-header.php";
include "../config/connection.php";

$result = mysqli_query($conn, "SELECT * FROM customers");
?>

<h3>Customers</h3>

<table>
<tr>
    <th>Name</th>
    <th>Phone</th>
</tr>

<?php while ($c = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $c['full_name']; ?></td>
    <td><?= $c['phone']; ?></td>
</tr>
<?php } ?>
</table>

<?php include "admin-footer.php"; ?>