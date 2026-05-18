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

$studyStmt = db()->prepare('SELECT * FROM studies WHERE id = :id');
$studyStmt->execute([':id' => $id]);
$study = $studyStmt->fetch();

if (!$study) {
    redirect('index.php');
}

$levels = db()->query('SELECT id, nama FROM level ORDER BY id ASC')->fetchAll();

$error = null;

$nama = (string)$study['nama'];
$idlevel = (int)$study['idlevel'];
$keterangan = (string)$study['keterangan'];
$tahun_lulus = (string)$study['tahun_lulus'];
$currentPhoto = (string)$study['foto_sekolah'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaInput = trim((string)($_POST['nama'] ?? ''));
    $idlevelInput = (int)($_POST['idlevel'] ?? 0);
    $keteranganInput = trim((string)($_POST['keterangan'] ?? ''));
    $tahunInput = trim((string)($_POST['tahun_lulus'] ?? ''));

    if ($namaInput === '' || $idlevelInput <= 0 || $tahunInput === '') {
        $error = 'Nama, Jenjang, and Tahun Lulus are required.';
    } else {
        $newPhotoFilename = null;

        // If a new file is uploaded, replace photo.
        if (isset($_FILES['foto_sekolah']) && $_FILES['foto_sekolah']['error'] === UPLOAD_ERR_OK && (string)$_FILES['foto_sekolah']['tmp_name'] !== '') {
            $originalName = (string)($_FILES['foto_sekolah']['name'] ?? '');
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array($ext, $allowed, true)) {
                $error = 'Invalid photo file type.';
            } else {
                $newPhotoFilename = 'study_' . bin2hex(random_bytes(8)) . '.' . $ext;
                $targetPath = uploads_dir() . DIRECTORY_SEPARATOR . $newPhotoFilename;

                if (!move_uploaded_file((string)$_FILES['foto_sekolah']['tmp_name'], $targetPath)) {
                    $error = 'Failed to upload new photo.';
                }
            }
        }

        if ($error === null) {
            $fotoToSave = $newPhotoFilename ?? $currentPhoto;

            try {
                $stmt = db()->prepare(
                    'UPDATE studies
                     SET nama = :nama, idlevel = :idlevel, keterangan = :keterangan, tahun_lulus = :tahun_lulus, foto_sekolah = :foto_sekolah
                     WHERE id = :id'
                );
                $stmt->execute([
                    ':nama' => $namaInput,
                    ':idlevel' => $idlevelInput,
                    ':keterangan' => $keteranganInput,
                    ':tahun_lulus' => $tahunInput,
                    ':foto_sekolah' => $fotoToSave,
                    ':id' => $id,
                ]);

                // Remove old photo only after DB update succeeded.
                if ($newPhotoFilename !== null) {
                    $oldPath = uploads_dir() . DIRECTORY_SEPARATOR . $currentPhoto;
                    if ($currentPhoto !== '' && file_exists($oldPath)) {
                        @unlink($oldPath);
                    }
                }

                set_flash('success', 'Study berhasil diubah.');
                redirect('index.php');
            } catch (Throwable $e) {
                // Cleanup new photo if DB update fails.
                if ($newPhotoFilename !== null && file_exists(uploads_dir() . DIRECTORY_SEPARATOR . $newPhotoFilename)) {
                    @unlink(uploads_dir() . DIRECTORY_SEPARATOR . $newPhotoFilename);
                }
                $error = 'Failed to update study: ' . $e->getMessage();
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
    <title>Edit Study</title>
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
            <h2 class="mb-3">Edit Study</h2>

            <?php if ($error !== null): ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo htmlspecialchars((string)$error, ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="card card-body shadow-sm">
                <div class="mb-3">
                    <label class="form-label" for="nama">Nama</label>
                    <input id="nama" name="nama" type="text" class="form-control" value="<?php echo htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="idlevel">Jenjang</label>
                    <select id="idlevel" name="idlevel" class="form-select" required>
                        <?php foreach ($levels as $lv): ?>
                            <?php
                            $selected = ((int)$lv['id'] === $idlevel) ? 'selected' : '';
                            ?>
                            <option value="<?php echo (int)$lv['id']; ?>" <?php echo $selected; ?>>
                                <?php echo h((string)$lv['nama']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="keterangan">Keterangan</label>
                    <textarea id="keterangan" name="keterangan" class="form-control" rows="4"><?php echo htmlspecialchars($keterangan, ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="tahun_lulus">Tahun Lulus</label>
                    <input id="tahun_lulus" name="tahun_lulus" type="text" class="form-control" value="<?php echo htmlspecialchars($tahun_lulus, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="foto_sekolah">Foto Sekolah</label>
                    <div class="mb-2">
                        <?php if ($currentPhoto !== '' && file_exists(uploads_dir() . DIRECTORY_SEPARATOR . $currentPhoto)): ?>
                            <img
                                src="<?php echo $baseUrl . 'uploads/' . h($currentPhoto); ?>"
                                alt="Current photo"
                                style="width: 160px; height: 120px; object-fit: cover; border-radius: 8px;"
                                class="img-thumbnail"
                            >
                        <?php else: ?>
                            <div class="text-muted">No current photo.</div>
                        <?php endif; ?>
                    </div>
                    <input id="foto_sekolah" name="foto_sekolah" type="file" class="form-control" accept="image/*">
                    <div class="form-text">Upload a new photo to replace the current one.</div>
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

