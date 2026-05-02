<?php
require_once "../config/database.php";
$page_title = 'Create Quiz - Quiz Platform';
include 'layout/header.php';
?>

<h2 class="section-heading">Create Quiz</h2>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="../controllers/createQuizController.php" method="POST">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="category_id" class="form-label">Category</label>
                <select class="form-select" name="category_id" id="category_id">
                    <?php
                    $sql = "SELECT * FROM categories";
                    $stmt = $pdo->query($sql);
                    $cats = $stmt->fetchAll();
                    foreach ($cats as $c):
                    ?>
                    <option value="<?php echo (int) $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="time_limit" class="form-label">Time Limit (minutes)</label>
                <input type="number" class="form-control" id="time_limit" name="time_limit" min="1" value="10">
            </div>
            <button type="submit" class="btn btn-primary">Create Quiz</button>
            <a href="admin_panel.php" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
