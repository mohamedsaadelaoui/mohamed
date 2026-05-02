<?php
require_once "../config/database.php";
$sql = "SELECT * FROM quizzes";
$stmt = $pdo->query($sql);
$quizzes = $stmt->fetchAll();
$page_title = 'Quizzes - Quiz Platform';
include 'layout/header.php';
?>

<h2 class="section-heading">Available Quizzes</h2>

<div class="row g-4">
    <?php foreach ($quizzes as $quiz): ?>
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="card quiz-card">
            <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($quiz['title']); ?></h5>
                <?php if (!empty($quiz['description'])): ?>
                <p class="card-text"><?php echo htmlspecialchars($quiz['description']); ?></p>
                <?php endif; ?>
                <a href="quiz_page.php?id=<?php echo (int) $quiz['id']; ?>" class="btn btn-primary">Start Quiz</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php if (empty($quizzes)): ?>
<div class="alert alert-info">No quizzes available yet. Check back later!</div>
<?php endif; ?>

<?php include 'layout/footer.php'; ?>
