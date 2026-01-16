<?php
include 'db/connection.php';
include 'auth_check.php';

$user_id = $_SESSION['user_id'];

$query = mysqli_prepare($conn,
    "SELECT username, email FROM users WHERE id = ?"
);
mysqli_stmt_bind_param($query, "i", $user_id);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$user = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="profile-page">

    <div class="profile-card">
        <h2>My Profile</h2>

        <form method="POST" action="update_profile.php">

            <label>Username</label>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']); ?>" required autocomplete="off">

            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']); ?>" required autocomplete="off">

            <label>New Password (optional)</label>
            <input type="password" name="password" placeholder="Leave blank to keep current password">

            <button name="update">Update Profile</button>
        </form>

        <a href="index.php" class="back-link">← Back to tasks</a>
    </div>

</div>

</body>
</html>
