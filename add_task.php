<?php
include 'db/connection.php';
include 'auth_check.php';

$user_id = $_SESSION['user_id'];

if (isset($_POST['add'])) {
    $title = htmlspecialchars($_POST['title']);
    $description = htmlspecialchars($_POST['description']);
    $priority = $_POST['priority'];
    $due_date = $_POST['due_date'];

    $query = "INSERT INTO tasks (user_id, title, description, priority, due_date) VALUES ('$user_id', '$title', '$description', '$priority', '$due_date')";
    mysqli_query($conn, $query);

    header("Location: index.php");
}
?>
