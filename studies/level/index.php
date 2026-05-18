<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require __DIR__ . '/../../config.php';

require_login('../../index.php?page=login');
$baseUrl = '../../';

$levelError = $_SESSION['level_error'] ?? null;
unset($_SESSION['level_error']);

// Fetch all levels
$levels = db()->query('SELECT id, nama FROM level ORDER BY id ASC')->fetchAll();

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php $bootswatchTheme = 'cosmo'; ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/<?php echo $bootswatchTheme; ?>/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>Jenjang Management</title>
</head>
<body>
<div class="container py-3">
    <div class="row">
        <?php include __DIR__ . '/../../components/header.php'; ?>
    </div>
    <div class="row">
        <?php include __DIR__ . '/../../components/menu.php'; ?>
    </div>

    <?php include __DIR__ . '/../../components/flash.php'; ?>

    <div class="row g-3 mt-1">
        <?php include __DIR__ . '/../../components/sidebar.php'; ?>

        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="mb-0">Jenjang</h2>
                <a class="btn btn-primary btn-sm" href="create.php">Add Jenjang</a>
            </div>

            <?php if (!empty($levelError)): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo htmlspecialchars((string)$levelError, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead>
                    <tr>
                        <th style="width: 90px;">ID</th>
                        <th>Nama Jenjang</th>
                        <th style="width: 220px;" class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!$levels): ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted">No jenjang data.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($levels as $lvl): ?>
                            <tr>
                                <td><?php echo (int)$lvl['id']; ?></td>
                                <td><?php echo h((string)$lvl['nama']); ?></td>
                                <td class="text-end">
                                    <a class="btn btn-outline-primary btn-sm" href="edit.php?id=<?php echo (int)$lvl['id']; ?>">Edit</a>
                                    <a class="btn btn-outline-danger btn-sm"
                                       href="delete.php?id=<?php echo (int)$lvl['id']; ?>"
                                       onclick="return confirm('Delete this jenjang? This may fail if used by studies.');">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../../components/footer.php'; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

