<?php
session_start();
include("../includes/db.php");

if ($_SESSION['role'] !== 'admin') {
    echo "Access denied";
    exit();
}

// Add department
if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $stmt = $conn->prepare("INSERT INTO departments (name) VALUES (?)");
    $stmt->bind_param("s", $name);
    $stmt->execute();
}

// Delete department
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM departments WHERE id = $id");
}

$departments = $conn->query("SELECT * FROM departments");
?>

<h2>Manage Departments</h2>
<form method="post">
    <input type="text" name="name" placeholder="Department name" required>
    <button type="submit" name="add">Add Department</button>
</form>

<table border="1">
    <tr><th>ID</th><th>Name</th><th>Action</th></tr>
    <?php while($row = $departments->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this department?')">Delete</a></td>
    </tr>
    <?php endwhile; ?>
</table>
