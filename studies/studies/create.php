<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require __DIR__ . '/../../config.php';

require_login('../../index.php?page=login');
$baseUrl = '../../';

$levels = db()->query('SELECT id, nama FROM level ORDER BY id ASC')->fetchAll();

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim((string)($_POST['nama'] ?? ''));
    $idlevel = (int)($_POST['idlevel'] ?? 0);
    $keterangan = trim((string)($_POST['keterangan'] ?? ''));
    $tahun_lulus = trim((string)($_POST['tahun_lulus'] ?? ''));

    if ($nama === '' || $idlevel <= 0 || $tahun_lulus === '') {
        $error = 'Nama, Jenjang, and Tahun Lulus are required.';
    } else {
        // Handle upload
        $fotoFilename = null;
        if (!isset($_FILES['foto_sekolah']) || $_FILES['foto_sekolah']['error'] !== UPLOAD_ERR_OK) {
            $error = 'Photo sekolah is required.';
        } else {
            $originalName = (string)($_FILES['foto_sekolah']['name'] ?? '');
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array($ext, $allowed, true)) {
                $error = 'Invalid photo file type.';
            } else {
                $fotoFilename = 'study_' . bin2hex(random_bytes(8)) . '.' . $ext;
                $targetPath = uploads_dir() . DIRECTORY_SEPARATOR . $fotoFilename;

                if (!move_uploaded_file((string)$_FILES['foto_sekolah']['tmp_name'], $targetPath)) {
                    $error = 'Failed to upload photo.';
                } else {
                    try {
                        $stmt = db()->prepare(
                            'INSERT INTO studies (nama, idlevel, keterangan, tahun_lulus, foto_sekolah)
                             VALUES (:nama, :idlevel, :keterangan, :tahun_lulus, :foto_sekolah)'
                        );
                        $stmt->execute([
                            ':nama' => $nama,
                            ':idlevel' => $idlevel,
                            ':keterangan' => $keterangan,
                            ':tahun_lulus' => $tahun_lulus,
                            ':foto_sekolah' => $fotoFilename,
                        ]);
                        set_flash('success', 'Study berhasil ditambahkan.');
                        redirect('index.php');
                    } catch (Throwable $e) {
                        // Cleanup uploaded file if DB insert fails.
                        if ($fotoFilename && file_exists(uploads_dir() . DIRECTORY_SEPARATOR . $fotoFilename)) {
                            @unlink(uploads_dir() . DIRECTORY_SEPARATOR . $fotoFilename);
                        }
                        $error = 'Failed to create study: ' . $e->getMessage();
                    }
                }
            }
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
    <title>Create Study</title>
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
            <h2 class="mb-3">Add Study</h2>

            <?php if ($error !== null): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo htmlspecialchars((string)$error, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="card card-body shadow-sm">
                <div class="mb-3">
                    <label class="form-label" for="nama">Nama</label>
                    <input id="nama" name="nama" type="text" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="idlevel">Jenjang</label>
                    <select id="idlevel" name="idlevel" class="form-select" required>
                        <option value="">-- Select Jenjang --</option>
                        <?php foreach ($levels as $lv): ?>
                            <option value="<?php echo (int)$lv['id']; ?>">
                                <?php echo h((string)$lv['nama']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="keterangan">Keterangan</label>
                    <textarea id="keterangan" name="keterangan" class="form-control" rows="4"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="tahun_lulus">Tahun Lulus</label>
                    <input id="tahun_lulus" name="tahun_lulus" type="text" class="form-control" placeholder="e.g. 2022" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="foto_sekolah">Foto Sekolah</label>
                    <input id="foto_sekolah" name="foto_sekolah" type="file" class="form-control" accept="image/*" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Save</button>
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

