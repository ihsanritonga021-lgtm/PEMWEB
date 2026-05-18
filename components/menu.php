    <?php
// Navbar: includes login/logout based on $_SESSION.
$username = $_SESSION['user'] ?? null;
$role = $_SESSION['role'] ?? null;
$baseUrlForHref = isset($baseUrl) ? (string)$baseUrl : '';
?>
<div class="col-12">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary rounded-3 shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo $baseUrlForHref; ?>index.php?page=home">
                My Porto
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $baseUrlForHref; ?>index.php?page=home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $baseUrlForHref; ?>index.php?page=about">About Me</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $baseUrlForHref; ?>index.php?page=contact">Contact Me</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            My Studies
                        </a>
                        <ul class="dropdown-menu">
                            <?php if ($username !== null): ?>
                                <li>
                                    <a class="dropdown-item" href="<?php echo $baseUrlForHref; ?>studies/level/index.php">Jenjang</a>
                                </li>
                            <?php endif; ?>
                            <li>
                                <a class="dropdown-item" href="<?php echo $baseUrlForHref; ?>studies/studies/index.php">Studies</a>
                            </li>
                        </ul>
                    </li>

                    <?php if ($username === null): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo $baseUrlForHref; ?>index.php?page=login">Login</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>
                                <?php if ($role !== null) echo ' (' . htmlspecialchars($role, ENT_QUOTES, 'UTF-8') . ')'; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="<?php echo $baseUrlForHref; ?>auth/logout.php">Logout</a>
                                </li>
                            </ul>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</div>

