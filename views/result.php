<?php
session_start();
require_once "../config/database.php";
$answers = isset($_POST['answer']) ? $_POST['answer'] : [];
$score = 0;
foreach ($answers as $question_id => $answer_id) {
    $sql = "SELECT is_correct FROM answers WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$answer_id]);
    $row = $stmt->fetch();
    if ($row && $row['is_correct']) {
        $score++;
    }
}
$total = count($answers);
$percentage = $total > 0 ? round(($score / $total) * 100) : 0;

if (!empty($_SESSION['user_id']) && $total > 0 && isset($_POST['quiz_id'])) {
    $stmt = $pdo->prepare('INSERT INTO quiz_attempts (user_id, quiz_id, score) VALUES (?, ?, ?)');
    $stmt->execute([(int) $_SESSION['user_id'], (int) $_POST['quiz_id'], $score]);
}

$page_title = 'Quiz Result - Quiz Platform';
include 'layout/header.php';
?>

<div class="row justify-content-center py-4">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="alert alert-success result-alert text-center" role="alert">
            <h4 class="alert-heading mb-3">Quiz Complete!</h4>
            <p class="mb-2 fs-4">Your Score: <strong><?php echo $score; ?></strong> / <?php echo $total; ?></p>
            <p class="mb-3"><?php echo $percentage; ?>% correct</p>
            <div class="progress score-progress mb-3" role="progressbar" aria-valuenow="<?php echo $percentage; ?>" aria-valuemin="0" aria-valuemax="100">
                <div class="progress-bar bg-success" style="width: <?php echo $percentage; ?>%"><?php echo $percentage; ?>%</div>
            </div>
            <hr>
            <a href="quiz_list.php" class="btn btn-primary">Back to Quizzes</a>
            <a href="dashboard.php" class="btn btn-outline-secondary">Dashboard</a>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
