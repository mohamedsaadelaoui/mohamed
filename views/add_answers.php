<?php
require_once "../config/database.php";
$page_title = 'Add Answers - Quiz Platform';
include 'layout/header.php';
?>

<h2 class="section-heading">Add Answers</h2>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="../controllers/addAnswerController.php" method="POST">
            <div class="mb-3">
                <label for="question_id" class="form-label">Question</label>
                <select class="form-select" name="question_id" id="question_id" required>
                    <?php
                    $sql = "SELECT * FROM questions";
                    $stmt = $pdo->query($sql);
                    $questions = $stmt->fetchAll();
                    foreach ($questions as $q):
                    ?>
                    <option value="<?php echo (int) $q['id']; ?>"><?php echo htmlspecialchars($q['question_text']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="a1" class="form-label">Answer 1</label>
                <input type="text" class="form-control" id="a1" name="a1" required>
            </div>
            <div class="mb-3">
                <label for="a2" class="form-label">Answer 2</label>
                <input type="text" class="form-control" id="a2" name="a2" required>
            </div>
            <div class="mb-3">
                <label for="a3" class="form-label">Answer 3</label>
                <input type="text" class="form-control" id="a3" name="a3" required>
            </div>
            <div class="mb-3">
                <label for="a4" class="form-label">Answer 4</label>
                <input type="text" class="form-control" id="a4" name="a4" required>
            </div>
            <div class="mb-3">
                <label for="correct" class="form-label">Correct Answer (1-4)</label>
                <input type="number" class="form-control" id="correct" name="correct" min="1" max="4" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Answers</button>
            <a href="admin_panel.php" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
