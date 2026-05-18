<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require __DIR__ . '/../../config.php';

$baseUrl = '../../';
$isLoggedIn = isset($_SESSION['user']);

$studiesError = $_SESSION['studies_error'] ?? null;
unset($_SESSION['studies_error']);

$sql = 'SELECT s.id, s.nama, s.idlevel, l.nama AS level_nama, s.tahun_lulus, s.keterangan, s.foto_sekolah
        FROM studies s
        INNER JOIN level l ON l.id = s.idlevel
        ORDER BY s.id DESC';
$studies = db()->query($sql)->fetchAll();

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php $bootswatchTheme = 'cosmo'; ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/<?php echo $bootswatchTheme; ?>/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>Studies Management</title>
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
                <h2 class="mb-0">Studies</h2>
                <?php if ($isLoggedIn): ?>
                    <a class="btn btn-primary btn-sm" href="create.php">Add Study</a>
                <?php endif; ?>
            </div>

            <?php if (!$isLoggedIn): ?>
                <div class="alert alert-secondary" role="alert">
                    You are viewing <strong>read-only</strong> studies. Login to manage (CRUD).
                </div>
            <?php endif; ?>

            <?php if (!empty($studiesError)): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo htmlspecialchars((string)$studiesError, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jenjang</th>
                        <th style="width: 120px;">Tahun Lulus</th>
                        <th style="width: 110px;">Photo</th>
                        <?php if ($isLoggedIn): ?>
                            <th style="width: 220px;" class="text-end">Actions</th>
                        <?php endif; ?>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (!$studies): ?>
                        <tr>
                            <td colspan="<?php echo $isLoggedIn ? 5 : 4; ?>" class="text-center text-muted">No study data.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($studies as $s): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?php echo h((string)$s['nama']); ?></div>
                                    <?php if (!empty($s['keterangan'])): ?>
                                        <div class="text-muted small"><?php echo h((string)$s['keterangan']); ?></div>
                                    <?php endif; ?>
                                    <div class="mt-1">
                                        <a class="btn btn-link btn-sm px-0" href="detail.php?id=<?php echo (int)$s['id']; ?>">Detail</a>
                                    </div>
                                </td>
                                <td><?php echo h((string)$s['level_nama']); ?></td>
                                <td><?php echo h((string)$s['tahun_lulus']); ?></td>
                                <td>
                                    <?php if (!empty($s['foto_sekolah'])): ?>
                                        <img
                                            src="<?php echo $baseUrl . 'uploads/' . h((string)$s['foto_sekolah']); ?>"
                                            alt="School photo"
                                            style="width: 80px; height: 60px; object-fit: cover; border-radius: 6px;"
                                        >
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <?php if ($isLoggedIn): ?>
                                    <td class="text-end">
                                        <a class="btn btn-outline-primary btn-sm" href="edit.php?id=<?php echo (int)$s['id']; ?>">Edit</a>
                                        <a class="btn btn-outline-danger btn-sm"
                                           href="delete.php?id=<?php echo (int)$s['id']; ?>"
                                           onclick="return confirm('Delete this study and its photo?');">
                                            Delete
                                        </a>
                                    </td>
                                <?php endif; ?>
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

