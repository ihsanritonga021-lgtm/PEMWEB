<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$loginError = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);
?>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="card-title mb-3">Login</h2>

        <?php if (!empty($loginError)): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo htmlspecialchars((string)$loginError, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <form action="auth/login.php" method="post" class="needs-validation" novalidate>
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input id="username" name="username" type="text" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input id="password" name="password" type="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Login</button>
            <a class="btn btn-link" href="index.php?page=home">Cancel</a>
        </form>
        <p class="mt-3 mb-0">
             Belum punya akun?
            <a href="index.php?page=register">Register disini</a>
        </p>
    </div>
</div>

