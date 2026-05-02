<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$page_title = 'Dashboard - Quiz Platform';
include 'layout/header.php';
?>

<div class="row py-4">
    <div class="col-12">
        <h1 class="h3 fw-bold mb-4">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
        <div class="row g-3">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card quiz-card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Start a Quiz</h5>
                        <p class="card-text">Browse and take available quizzes.</p>
                        <a href="quiz_list.php" class="btn btn-primary mt-auto">Start Quiz</a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card quiz-card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Leaderboard</h5>
                        <p class="card-text">See top scores and rankings.</p>
                        <a href="leaderboard.php" class="btn btn-outline-primary mt-auto">View Leaderboard</a>
                    </div>
                </div>
            </div>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card quiz-card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Admin Panel</h5>
                        <p class="card-text">Create quizzes and manage content.</p>
                        <a href="admin_panel.php" class="btn btn-outline-secondary mt-auto">Admin Dashboard</a>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
