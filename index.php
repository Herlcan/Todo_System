<?php
include 'db/connection.php';
include 'auth_check.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Task Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="app-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <h3>Add Task</h3>

        <form method="POST" action="add_task.php">
            <input type="text" name="title" placeholder="Task Title" required>

            <textarea name="description" placeholder="Task Description"></textarea>

            <select name="priority">
                <option>High</option>
                <option selected>Medium</option>
                <option>Low</option>
            </select>

            <input type="date" name="due_date">

            <button type="submit" name="add">Add Task</button>
        </form>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <h2>My Tasks</h2>

        <div class="top-bar">
            <div class="welcome">
                Welcome, <?= htmlspecialchars($_SESSION['username']); ?>
            </div>

            <a href="profile.php" class="profile-icon">
                👤
            </a>
            <a href="logout.php" class="logout-link">Logout</a>
        </div>


        <!-- SEARCH & FILTER -->
        <div class="controls">
            <form method="GET">
                <input type="text" name="search" placeholder="Search tasks" autocomplete="off">
                <select name="filter">
                    <option value="">All</option>
                    <option value="Pending">Pending</option>
                    <option value="Completed">Completed</option>
                </select>
                <button type="submit">Apply</button>
            </form>
        </div>

        <table>
            <tr>
                <th>Title</th>
                <th>Priority</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>

            <?php
            $where = "1";
            $user_id = $_SESSION['user_id'];
            if (!empty($_GET['search'])) {
                $s = $_GET['search'];
                $where .= " AND title LIKE '%$s%'";
            }
            if (!empty($_GET['filter'])) {
                $f = $_GET['filter'];
                $where .= " AND status='$f'";
            }

            $result = mysqli_query($conn, "SELECT * FROM tasks WHERE $where AND user_id=$user_id ORDER BY created_at DESC");
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?= $row['title']; ?></td>
                <td><?= $row['priority']; ?></td>
                <td><?= $row['due_date']; ?></td>
                <td class="<?= strtolower($row['status']); ?>">
                    <?= $row['status']; ?>
                </td>
                <td>
                    <a href="#edit-<?= $row['id']; ?>">Edit</a>|
                    <a href="update_status.php?id=<?= $row['id']; ?>">Done</a> |
                    <a href="delete_task.php?id=<?= $row['id']; ?>">Delete</a>
                </td>
            </tr>

            <div id="edit-<?= $row['id']; ?>" class="modal">
                <div class="modal-card">
                    <h3>Edit Task</h3>

                    <form method="POST" action="edit_task.php">
                        <input type="hidden" name="id" value="<?= $row['id']; ?>">

                        <input type="text" name="title" value="<?= $row['title']; ?>" required>

                        <textarea name="description"><?= $row['description']; ?></textarea>

                        <select name="priority">
                            <option <?= $row['priority']=="High"?"selected":""; ?>>High</option>
                            <option <?= $row['priority']=="Medium"?"selected":""; ?>>Medium</option>
                            <option <?= $row['priority']=="Low"?"selected":""; ?>>Low</option>
                        </select>

                        <input type="date" name="due_date" value="<?= $row['due_date']; ?>">

                        <div class="modal-actions">
                            <button type="submit" name="update">Save</button>
                            <a href="#" class="cancel">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>

            <?php } ?>
        </table>
    </main>

</div>

</body>
</html>
