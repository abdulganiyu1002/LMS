<?php
session_start();
include("../includes/db.php");

if ($_SESSION['role'] !== 'admin') {
    echo "Access denied";
    exit();
}

$departments = $conn->query("SELECT * FROM departments");

// Add course
if (isset($_POST['add'])) {
    $title = trim($_POST['title']);
    $code = trim($_POST['code']);
    $dept_id = intval($_POST['department_id']);
    $stmt = $conn->prepare("INSERT INTO courses (title, code, department_id) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $title, $code, $dept_id);
    $stmt->execute();
}

// Delete course
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM courses WHERE id = $id");
}

$courses = $conn->query("SELECT courses.*, departments.name AS dept_name 
                         FROM courses JOIN departments ON courses.department_id = departments.id");
?>

<h2>Manage Courses</h2>
<form method="post">
    <input type="text" name="title" placeholder="Course title" required>
    <input type="text" name="code" placeholder="Course code" required>
    <select name="department_id" required>
        <option value="">Select Department</option>
        <?php while($d = $departments->fetch_assoc()): ?>
            <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
        <?php endwhile; ?>
    </select>
    <button type="submit" name="add">Add Course</button>
</form>

<table border="1">
    <tr><th>ID</th><th>Title</th><th>Code</th><th>Department</th><th>Action</th></tr>
    <?php while($row = $courses->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['title']) ?></td>
        <td><?= htmlspecialchars($row['code']) ?></td>
        <td><?= htmlspecialchars($row['dept_name']) ?></td>
        <td><a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this course?')">Delete</a></td>
    </tr>
    <?php endwhile; ?>
</table>
