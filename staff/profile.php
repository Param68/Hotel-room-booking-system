<?php
include "staff-header.php";
include "../config/connection.php";

$id = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE user_id=$id"));
?>

<h3>My Profile</h3>
<p>Name: <?= $user['full_name']; ?></p>
<p>Username: <?= $user['username']; ?></p>

<?php include "staff-footer.php"; ?>