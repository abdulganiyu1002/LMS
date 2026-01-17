<?php
require_once '../vendor/autoload.php'; // PDF parser
use Smalot\PdfParser\Parser;

session_start();
include("../includes/db.php");

if ($_SESSION['role'] !== 'admin') {
    echo "Access denied";
    exit();
}

$msg = "";

if (isset($_POST['upload'])) {
    $file = $_FILES['file']['tmp_name'];
    $test_id = intval($_POST['test_id']);

    $parser = new Parser();
    $pdf = $parser->parseFile($file);
    $text = $pdf->getText();

    // Break lines and parse each question
    $lines = preg_split("/\r\n|\n|\r/", $text);

    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line)) continue;

        // Determine question type
        if (preg_match('/a\)|A\)|A\./', $line)) {
            $type = 'objective';
            $question_text = strtok($line, "a)");
            $options = ""; // Optional: extract using more logic
            $correct_answer = "";
        } else {
            $type = 'essay';
            $question_text = $line;
            $options = "";
            $correct_answer = "";
        }

        $stmt = $conn->prepare("INSERT INTO questions (test_id, question_text, type, options, correct_answer) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $test_id, $question_text, $type, $options, $correct_answer);
        $stmt->execute();
    }

    $msg = "Questions uploaded from PDF successfully.";
}
?>

<h2>Upload Questions from PDF</h2>
<?= $msg ?>
<form method="post" enctype="multipart/form-data">
    <input type="number" name="test_id" placeholder="Test ID" required><br><br>
    <input type="file" name="file" accept=".pdf" required><br><br>
    <button type="submit" name="upload">Upload PDF</button>
</form>
