<?php
session_start();
include("../includes/db.php");

if ($_SESSION['role'] !== 'admin') {
    echo "Access denied";
    exit();
}

$query = "
SELECT webcam_logs.*, users.name AS student_name, tests.title AS test_title 
FROM webcam_logs 
JOIN users ON webcam_logs.student_id = users.id 
JOIN tests ON webcam_logs.test_id = tests.id 
ORDER BY webcam_logs.timestamp DESC
";
$result = $conn->query($query);
?>

<h2>Webcam Logs</h2>
<table border="1">
    <tr>
        <th>Student</th>
        <th>Test</th>
        <th>Snapshot</th>
        <th>Timestamp</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row['student_name']) ?></td>
        <td><?= htmlspecialchars($row['test_title']) ?></td>
        <td><img src="<?= substr($row['image_path'], 3) ?>" width="100"></td>
        <td><?= $row['timestamp'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>
