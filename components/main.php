<?php
// Dynamic main content loader with whitelist validation.
$allowed_pages = $allowed_pages ?? ['home', 'about', 'contact', 'login'];

$page = $_GET['page'] ?? ($page ?? 'home');
if (!in_array($page, $allowed_pages, true)) {
    $page = 'home';
}

$pagePath = __DIR__ . '/../pages/' . basename((string)$page) . '.php';

if (!file_exists($pagePath)) {
    $pagePath = __DIR__ . '/../pages/home.php';
}
?>

<div class="col-md-9">
    <div class="min-vh-50">
        <?php include $pagePath; ?>
    </div>
</div>

