<?php
include 'db/connection.php';
include 'auth_check.php';

$user_id = $_SESSION['user_id'];

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = htmlspecialchars($_POST['title']);
    $description = htmlspecialchars($_POST['description']);
    $priority = $_POST['priority'];
    $due_date = $_POST['due_date'];

    mysqli_query($conn, "UPDATE tasks SET title='$title', description='$description', priority='$priority', due_date='$due_date' WHERE id=$id AND user_id=$user_id limit 1");

    header("Location: index.php");
}
?>
