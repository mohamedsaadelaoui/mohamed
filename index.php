<?php
require_once "config/database.php";
$page_title = 'Quiz Platform - Home';
$layout_base = '';
$nav_base = 'views/';
include 'views/layout/header.php';
?>

<div class="row justify-content-center py-5">
    <div class="col-lg-8 text-center">
        <h1 class="display-5 fw-bold mb-3">Welcome to Quiz Platform</h1>
        <p class="lead text-muted mb-4">Test your knowledge with our quizzes. Sign in to get started.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="views/login.php" class="btn btn-primary btn-lg px-4">Login</a>
            <a href="views/register.php" class="btn btn-outline-primary btn-lg px-4">Register</a>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>
