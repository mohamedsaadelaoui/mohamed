<?php
require_once "../config/database.php";
$page_title = 'Add Question - Quiz Platform';
include 'layout/header.php';
?>

<h2 class="section-heading">Add Question</h2>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="../controllers/addQuestionController.php" method="POST">
            <div class="mb-3">
                <label for="quiz_id" class="form-label">Quiz</label>
                <select class="form-select" name="quiz_id" id="quiz_id" required>
                    <?php
                    $sql = "SELECT * FROM quizzes";
                    $stmt = $pdo->query($sql);
                    $quizzes = $stmt->fetchAll();
                    foreach ($quizzes as $q):
                    ?>
                    <option value="<?php echo (int) $q['id']; ?>"><?php echo htmlspecialchars($q['title']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="question_text" class="form-label">Question</label>
                <input type="text" class="form-control" id="question_text" name="question_text" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Question</button>
            <a href="admin_panel.php" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
