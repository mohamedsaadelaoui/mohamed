<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "Access denied";
    exit;
}
require_once "../config/database.php";
$sql = "SELECT * FROM quizzes";
$stmt = $pdo->query($sql);
$quizzes = $stmt->fetchAll();
$page_title = 'Admin Panel - Quiz Platform';
include 'layout/header.php';
?>

<h2 class="section-heading">Admin Panel</h2>

<div class="row">
    <div class="col-lg-3 mb-4 mb-lg-0">
        <div class="admin-sidebar">
            <nav class="nav flex-column">
                <a class="nav-link active" href="create_quiz.php">Create Quiz</a>
                <a class="nav-link" href="add_question.php">Add Question</a>
                <a class="nav-link" href="add_answers.php">Add Answers</a>
                <a class="nav-link" href="dashboard.php">Back to Dashboard</a>
            </nav>
        </div>
    </div>
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3">Quick actions</h5>
                <div class="d-flex flex-wrap gap-2">
                    <a href="create_quiz.php" class="btn btn-primary">Create Quiz</a>
                    <a href="add_question.php" class="btn btn-outline-primary">Add Question</a>
                    <a href="add_answers.php" class="btn btn-outline-primary">Add Answers</a>
                </div>
            </div>
        </div>
        <h5 class="mt-4 mb-2">Quizzes</h5>
        <div class="table-responsive">
            <table class="table admin-table table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($quizzes as $q): ?>
                    <tr>
                        <td><?php echo (int) $q['id']; ?></td>
                        <td><?php echo htmlspecialchars($q['title']); ?></td>
                        <td>
                            <a href="quiz_page.php?id=<?php echo (int) $q['id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
