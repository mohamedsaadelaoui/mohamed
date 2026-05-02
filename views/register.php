<?php
$page_title = 'Register - Quiz Platform';
include 'layout/header.php';
?>

<div class="row justify-content-center py-4">
    <div class="col-12 col-sm-10 col-md-8 col-lg-5">
        <div class="card auth-card">
            <div class="card-body p-4">
                <h2 class="card-title text-center mb-4">Register</h2>
                <?php if (!empty($_GET['error']) && $_GET['error'] === 'email_exists'): ?>
                <div class="alert alert-warning" role="alert">This email is already registered. Please log in or use another email.</div>
                <?php endif; ?>
                <form action="../controllers/registerController.php" method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Register</button>
                    </div>
                </form>
                <p class="text-center text-muted mt-3 mb-0 small">Already have an account? <a href="login.php">Login</a></p>
            </div>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
