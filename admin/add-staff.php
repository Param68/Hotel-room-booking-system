<?php
include "admin-header.php";
include "../config/connection.php";

if (isset($_POST['add'])) {
    mysqli_query($conn,
        "INSERT INTO users (full_name, username, password, role)
         VALUES ('$_POST[name]', '$_POST[username]', '$_POST[password]', 'staff')"
    );
    header("Location: list-staff.php");
}
?>

<h3>Add Staff</h3>

<form method="post">
    <input name="name" placeholder="Full Name" required><br><br>
    <input name="username" placeholder="Username" required><br><br>
    <input name="password" placeholder="Password" required><br><br>
    <button name="add">Add</button>
</form>

<?php include "admin-footer.php"; ?>