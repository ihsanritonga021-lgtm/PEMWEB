<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require __DIR__ . '/../../config.php';

$baseUrl = '../../';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    redirect('index.php');
}

$stmt = db()->prepare(
    'SELECT s.id, s.nama, s.keterangan, s.tahun_lulus, s.foto_sekolah, l.nama AS jenjang
     FROM studies s
     INNER JOIN level l ON l.id = s.idlevel
     WHERE s.id = :id'
);
$stmt->execute([':id' => $id]);
$study = $stmt->fetch();

if (!$study) {
    set_flash('warning', 'Data study tidak ditemukan.');
    redirect('index.php');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php $bootswatchTheme = 'cosmo'; ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/<?php echo $bootswatchTheme; ?>/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>Study Detail</title>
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
                <h2 class="mb-0">Detail Study</h2>
                <a class="btn btn-outline-secondary btn-sm" href="index.php">Back</a>
            </div>

            <div class="card shadow-sm">
                <?php if (!empty($study['foto_sekolah'])): ?>
                    <img
                        src="<?php echo $baseUrl . 'uploads/' . h((string)$study['foto_sekolah']); ?>"
                        class="card-img-top"
                        alt="School photo"
                        style="max-height: 360px; object-fit: cover;"
                    >
                <?php endif; ?>

                <div class="card-body">
                    <h3 class="card-title"><?php echo h((string)$study['nama']); ?></h3>
                    <div class="text-muted mb-3">
                        Jenjang: <strong><?php echo h((string)$study['jenjang']); ?></strong>
                        &middot;
                        Tahun lulus: <strong><?php echo h((string)$study['tahun_lulus']); ?></strong>
                    </div>

                    <?php if (!empty($study['keterangan'])): ?>
                        <p class="card-text"><?php echo nl2br(h((string)$study['keterangan'])); ?></p>
                    <?php else: ?>
                        <p class="card-text text-muted">Tidak ada keterangan.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../../components/footer.php'; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

