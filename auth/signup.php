<?php
include '../db/connection.php';

$error = "";

if (isset($_POST['signup'])) {

    $username = addslashes($_POST['username']);
    $email = addslashes($_POST['email']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters";
    } else {

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed')";
        mysqli_query($conn, $query);

        header("Location: login.php");
        die;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body class="auth-page">

    <form class="auth-card" method="POST">
        <h2>Create Account</h2>

        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <input type="text" name="username" placeholder="Username" required autocomplete="off">
        <input type="email" name="email" placeholder="Email address" required autocomplete="off">

        <input type="password" name="password" placeholder="Password" required>

        <button name="signup">Sign Up</button>

        <p>Already have an account?<a href="login.php">Login</a></p>
    </form>

</body>

</html>
