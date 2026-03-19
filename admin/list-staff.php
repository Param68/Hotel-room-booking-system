<?php
include "admin-header.php";
include "../config/connection.php";

$result = mysqli_query($conn, "SELECT * FROM users WHERE role='staff'");
?>

<h3>Staff List</h3>
<a href="add-staff.php">➕ Add Staff</a>

<table border="1" cellpadding="8" cellspacing="0">
<tr>
    <th>Name</th>
    <th>Username</th>
    <th>Phone</th>
    <th>Email</th>
    <th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['full_name']; ?></td>
    <td><?= $row['username']; ?></td>
    <td><?= $row['phone']; ?></td>
    <td><?= $row['email']; ?></td>
    <td>
        <a href="edit-staff.php?id=<?= $row['user_id']; ?>">✏ Edit</a> |
        <a href="delete-staff.php?id=<?= $row['user_id']; ?>"
           onclick="return confirm('Are you sure you want to delete this staff?');">
           🗑 Delete
        </a>
    </td>
</tr>
<?php } ?>
</table>

<?php include "admin-footer.php"; ?>