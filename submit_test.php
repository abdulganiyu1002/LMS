<?php
session_start();
include("../includes/db.php");

$test_id = intval($_POST['test_id']);
$student_id = $_SESSION['user_id'];
$answers = $_POST['answer'];

foreach ($answers as $qid => $ans) {
    $qid = intval($qid);
    $stmt = $conn->prepare("INSERT INTO answers (question_id, student_id, answer_text) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $qid, $student_id, $ans);
    $stmt->execute();
}

// Optional auto-scoring (for objective only)
$score = 0;
foreach ($answers as $qid => $ans) {
    $row = $conn->query("SELECT * FROM questions WHERE id = $qid")->fetch_assoc();
    if ($row['type'] == 'objective' && trim($row['correct_answer']) == trim($ans)) {
        $score += 1;
    }
}

$conn->query("INSERT INTO results (student_id, test_id, score) VALUES ($student_id, $test_id, $score)");

echo "Test submitted successfully!";
?>
