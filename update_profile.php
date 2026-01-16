<?php
include 'db/connection.php';
include 'auth_check.php';

$user_id = $_SESSION['user_id'];

if (isset($_POST['update'])) {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email");
    }

    if (!empty($password)) {
        if (strlen($password) < 8) {
            die("Password too short");
        }

        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $query = "UPDATE users SET username='$username', email='$email', password='$password' WHERE id=$user_id";

        mysqli_query($conn, $query);

        header("Location: index.php");
        die;

    } else {

        $query = "UPDATE users SET username='$username', email='$email' WHERE id=$user_id";

        mysqli_query($conn, $query);

        header("Location: index.php");
        die;
    }

    $_SESSION['username'] = $username;

    header("Location: profile.php");
    exit();
}
?>
