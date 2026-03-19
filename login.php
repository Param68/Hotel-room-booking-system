<?php
session_start();
include "config/connection.php";

$error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $q = mysqli_query($conn, "
        SELECT * FROM users 
        WHERE username='$username' AND status='active'
    ");

    if (mysqli_num_rows($q) == 1) {
        $user = mysqli_fetch_assoc($q);

        if ($password== $user['password']) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role']    = $user['role'];

            header("Location: " . ($user['role']=='admin'
                ? "admin/admin-dashboard.php"
                : "staff/staff-dashboard.php"));
            exit;
        } else {
            $error = "Wrong password";
        }
    } else {
        $error = "User not found";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hotel Login</title>
    <link rel="stylesheet" href="login-style.css">
</head>
<body>

<div class="login-card">
    <h2>Hotel Grand View</h2>
    <p class="subtitle">Welcome back 👋</p>

    <?php if ($error) { ?>
        <div class="error"><?= $error ?></div>
    <?php } ?>

    <form method="post">
        <div class="input-box">
            <input type="text" name="username" required>
            <label>Username</label>
        </div>

        <div class="input-box">
            <input type="password" name="password" required>
            <label>Password</label>
        </div>

        <button name="login">Login</button>
    </form>
</div>

</body>
</html>