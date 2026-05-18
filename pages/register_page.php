<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$registerError = $_SESSION['register_error'] ?? null;
$registerSuccess = $_SESSION['register_success'] ?? null;

unset($_SESSION['register_error']);
unset($_SESSION['register_success']);
?>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="card-title mb-3">Register</h2>

        <?php if (!empty($registerError)): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo htmlspecialchars((string)$registerError, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($registerSuccess)): ?>
            <div class="alert alert-success" role="alert">
                <?php echo htmlspecialchars((string)$registerSuccess, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form action="auth/register.php" method="post" class="needs-validation" novalidate>
            
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input id="username" name="username" type="text" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input id="password" name="password" type="password" class="form-control" required>
                <div class="form-text">Minimal 6 karakter</div>
            </div>

            <div class="mb-3">
                <label for="confirm_password" class="form-label">Confirm Password</label>
                <input id="confirm_password" name="confirm_password" type="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success">Register</button>
            <a class="btn btn-link" href="index.php?page=login">Back to Login</a>
        </form>
    </div>
</div>