<?php
include "admin-header.php";
include "../config/connection.php";

$id = $_GET['id'];

// Fetch staff data
$result = mysqli_query($conn, "SELECT * FROM users WHERE user_id='$id'");
$staff = mysqli_fetch_assoc($result);

// Update staff
if (isset($_POST['update'])) {
    $full_name = $_POST['full_name'];
    $username  = $_POST['username'];
    $phone     = $_POST['phone'];
    $email     = $_POST['email'];
    $status    = $_POST['status'];

    $update = mysqli_query($conn, "
        UPDATE users SET
        full_name='$full_name',
        username='$username',
        phone='$phone',
        email='$email',
        status='$status'
        WHERE user_id='$id'
    ");

    if ($update) {
        header("Location: list-staff.php");
        exit;
    } else {
        echo "Update Failed!";
    }
}
?>

<h3>Edit Staff</h3>

<form method="post">
    <label>Full Name</label><br>
    <input type="text" name="full_name" value="<?= $staff['full_name']; ?>" required><br><br>

    <label>Username</label><br>
    <input type="text" name="username" value="<?= $staff['username']; ?>" required><br><br>

    <label>Phone</label><br>
    <input type="text" name="phone" value="<?= $staff['phone']; ?>"><br><br>

    <label>Email</label><br>
    <input type="email" name="email" value="<?= $staff['email']; ?>"><br><br>

    <label>Status</label><br>
    <select name="status">
        <option value="active" <?= ($staff['status']=='active')?'selected':''; ?>>Active</option>
        <option value="inactive" <?= ($staff['status']=='inactive')?'selected':''; ?>>Inactive</option>
    </select><br><br>

    <button type="submit" name="update">Update Staff</button>
</form>

<?php include "admin-footer.php"; ?>