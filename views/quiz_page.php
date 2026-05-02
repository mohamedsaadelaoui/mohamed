<?php
require_once "../config/database.php";
$quiz_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($quiz_id === false || $quiz_id < 1) {
    header('Location: quiz_list.php');
    exit;
}
$sql = "SELECT * FROM questions WHERE quiz_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$quiz_id]);
$questions = $stmt->fetchAll();
$page_title = 'Quiz - Quiz Platform';
include 'layout/header.php';
?>

<form action="result.php" method="POST">
    <input type="hidden" name="quiz_id" value="<?php echo (int) $quiz_id; ?>">
    <?php
    $qIndex = 0;
    foreach ($questions as $q):
        $qIndex++;
        $sql2 = "SELECT * FROM answers WHERE question_id = ?";
        $stmt2 = $pdo->prepare($sql2);
        $stmt2->execute([$q['id']]);
        $answers = $stmt2->fetchAll();
    ?>
    <div class="question-card card mb-4">
        <div class="card-header">Question <?php echo $qIndex; ?></div>
        <div class="card-body">
            <p class="mb-3 fw-semibold"><?php echo htmlspecialchars($q['question_text']); ?></p>
            <div class="answers">
                <?php foreach ($answers as $a): ?>
                <div class="form-check answer-option mb-2">
                    <input type="radio" class="form-check-input" name="answer[<?php echo (int) $q['id']; ?>]" value="<?php echo (int) $a['id']; ?>" id="q<?php echo $q['id']; ?>_a<?php echo $a['id']; ?>" required>
                    <label class="form-check-label w-100 py-2 px-3 rounded" for="q<?php echo $q['id']; ?>_a<?php echo $a['id']; ?>"><?php echo htmlspecialchars($a['answer_text']); ?></label>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <div class="quiz-submit-wrap">
        <div id="timer" class="bg-light border rounded mb-3"></div>
        <button type="submit" class="btn btn-primary btn-lg">Submit Quiz</button>
    </div>
</form>

<script src="../assets/js/timer.js"></script>

<?php include 'layout/footer.php'; ?>
