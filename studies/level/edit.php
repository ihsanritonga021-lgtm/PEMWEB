<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require __DIR__ . '/../../config.php';

require_login('../../index.php?page=login');
$baseUrl = '../../';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    redirect('index.php');
}

$level = db()->prepare('SELECT id, nama FROM level WHERE id = :id');
$level->execute([':id' => $id]);
$levelRow = $level->fetch();

if (!$levelRow) {
    redirect('index.php');
}

$error = null;
$nama = (string)$levelRow['nama'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaInput = trim((string)($_POST['nama'] ?? ''));
    if ($namaInput === '') {
        $error = 'Nama jenjang is required.';
    } else {
        try {
            $stmt = db()->prepare('UPDATE level SET nama = :nama WHERE id = :id');
            $stmt->execute([':nama' => $namaInput, ':id' => $id]);
            set_flash('success', 'Jenjang berhasil diubah.');
            redirect('index.php');
        } catch (Throwable $e) {
            $error = 'Failed to update level: ' . $e->getMessage();
        }
    }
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
    <title>Edit Jenjang</title>
</head>
<body>
<div class="container py-3">
    <div class="row">
        <?php include __DIR__ . '/../../components/header.php'; ?>
    </div>
    <div class="row">
        <?php include __DIR__ . '/../../components/menu.php'; ?>
    </div>

    <div class="row g-3 mt-1">
        <?php include __DIR__ . '/../../components/sidebar.php'; ?>

        <div class="col-md-9">
            <h2 class="mb-3">Edit Jenjang</h2>

            <?php if ($error !== null): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo htmlspecialchars((string)$error, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <form method="post" class="card card-body shadow-sm">
                <div class="mb-3">
                    <label class="form-label" for="nama">Nama</label>
                    <input id="nama" name="nama" type="text" class="form-control"
                           value="<?php echo htmlspecialchars((string)$nama, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a class="btn btn-outline-secondary" href="index.php">Back</a>
                </div>
            </form>
        </div>
    </div>

    <?php include __DIR__ . '/../../components/footer.php'; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

