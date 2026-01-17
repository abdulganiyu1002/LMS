<?php
session_start();
include("../includes/db.php");

$test_id = intval($_GET['test_id']);
$student_id = $_SESSION['user_id'];

$questions = $conn->query("SELECT * FROM questions WHERE test_id = $test_id");
?>

<form method="post" action="submit_test.php">
    <input type="hidden" name="test_id" value="<?= $test_id ?>">
    <?php while($q = $questions->fetch_assoc()): ?>
        <p><b><?= $q['question_text'] ?></b></p>
        <?php if ($q['type'] == 'objective'): 
            $opts = explode(";", $q['options']);
            foreach ($opts as $opt): ?>
                <input type="radio" name="answer[<?= $q['id'] ?>]" value="<?= $opt ?>"> <?= $opt ?><br>
        <?php endforeach; else: ?>
            <textarea name="answer[<?= $q['id'] ?>]" rows="4" cols="60" placeholder="Type your answer here..."></textarea>
        <?php endif; ?>
        <hr>
    <?php endwhile; ?>
    <input type="submit" value="Submit Test">
</form>
