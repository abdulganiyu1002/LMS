<?php
require_once '../vendor/autoload.php'; // PHPWord
use PhpOffice\PhpWord\IOFactory;

session_start();
include("../includes/db.php");

if ($_SESSION['role'] !== 'admin') {
    echo "Access denied";
    exit();
}

$msg = "";

if (isset($_POST['upload'])) {
    $file = $_FILES['file']['tmp_name'];

    $phpWord = IOFactory::load($file, 'Word2007');
    $text = "";

    foreach ($phpWord->getSections() as $section) {
        foreach ($section->getElements() as $element) {
            if (method_exists($element, 'getText')) {
                $text .= $element->getText() . "\n";
            }
        }
    }

    // Split questions by line or number (e.g., "1. What is...")
    $lines = preg_split("/\n|\r\n/", $text);
    $test_id = intval($_POST['test_id']);

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line == "") continue;

        // Detect type: if it has options, mark as objective; else essay
        if (strpos($line, 'a)') !== false || strpos($line, 'A.') !== false) {
            $type = 'objective';
            preg_match('/^(.*?)\s*(a\)|A\.).*/', $line, $matches);
            $question_text = $matches[1] ?? $line;
            $options = ""; // You can add smarter parsing here
            $correct = ""; // Or ask admins to later fill
        } else {
            $type = 'essay';
            $question_text = $line;
            $options = "";
            $correct = "";
        }

        $stmt = $conn->prepare("INSERT INTO questions (test_id, question_text, type, options, correct_answer) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $test_id, $question_text, $type, $options, $correct);
        $stmt->execute();
    }

    $msg = "Questions uploaded from DOCX successfully.";
}
?>

<h2>Upload Questions from DOCX</h2>
<?= $msg ?>
<form method="post" enctype="multipart/form-data">
    <input type="number" name="test_id" placeholder="Test ID" required><br><br>
    <input type="file" name="file" accept=".docx" required><br><br>
    <button type="submit" name="upload">Upload DOCX</button>
</form>
