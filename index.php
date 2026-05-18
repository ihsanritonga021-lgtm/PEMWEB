<?php
declare(strict_types=1);

session_start();
require __DIR__ . '/config.php';

$allowed_pages = ['home', 'about', 'contact', 'login', 'register'];
$page = $_GET['page'] ?? 'home';
if (!in_array($page, $allowed_pages, true)) {
    $page = 'home';
}

$baseUrl = ''; // Used by components for relative links.
$pageTitle = ucfirst($page);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php
    // Choose any Bootswatch theme: https://bootswatch.com/
    $bootswatchTheme = 'cosmo';
    ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/<?php echo $bootswatchTheme; ?>/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <title>Personal Home Page - <?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
</head>
<body>
<div class="container py-3">
    <div class="row">
        <?php include __DIR__ . '/components/header.php'; ?>
    </div>

    <div class="row">
        <?php include __DIR__ . '/components/menu.php'; ?>
    </div>

    <?php include __DIR__ . '/components/flash.php'; ?>

    <div class="row g-3 mt-1">
        <?php include __DIR__ . '/components/sidebar.php'; ?>
        <?php include __DIR__ . '/components/main.php'; ?>
    </div>

    <?php include __DIR__ . '/components/footer.php'; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

