<?php
include 'db/connection.php';
include 'auth_check.php';

$user_id = $_SESSION['user_id'];

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM tasks WHERE id=$id && user_id=$user_id limit 1");

header("Location: index.php");
?>
