<?php
session_start();
include("../includes/db.php");

if ($_SESSION['role'] !== 'admin') {
    echo "Access denied";
    exit();
}

$msg = "";
if (isset($_POST['upload'])) {
    $file = $_FILES['file']['tmp_name'];
    $handle = fopen($file, "r");
    $row = 0;

    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        if ($row++ === 0) continue; // skip header

        $name = $conn->real_escape_string($data[0]);
        $email = $conn->real_escape_string($data[1]);
        $password = password_hash($data[2], PASSWORD_DEFAULT);
        $role = $conn->real_escape_string($data[3]);

        $conn->query("INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')");
    }

    $msg = "Users uploaded successfully.";
}
?>

<h2>Bulk Upload Users</h2>
<?= $msg ?>
<form method="post" enctype="multipart/form-data">
    <input type="file" name="file" accept=".csv" required>
    <button type="submit" name="upload">Upload CSV</button>
</form>
