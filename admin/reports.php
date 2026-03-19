<?php
include "admin-header.php";
include "../config/connection.php";

$total = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings")
);
?>

<h3>Reports</h3>
<p>Total Bookings: <?= $total['total']; ?></p>

<?php include "admin-footer.php"; ?>