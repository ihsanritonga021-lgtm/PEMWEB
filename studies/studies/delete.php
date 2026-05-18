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

$stmt = db()->prepare('SELECT foto_sekolah FROM studies WHERE id = :id');
$stmt->execute([':id' => $id]);
$row = $stmt->fetch();

if (!$row) {
    redirect('index.php');
}

$foto = (string)($row['foto_sekolah'] ?? '');

try {
    $del = db()->prepare('DELETE FROM studies WHERE id = :id');
    $del->execute([':id' => $id]);

    if ($foto !== '') {
        $path = uploads_dir() . DIRECTORY_SEPARATOR . $foto;
        if (file_exists($path)) {
            @unlink($path);
        }
    }

    set_flash('success', 'Study berhasil dihapus.');
} catch (Throwable $e) {
    $_SESSION['studies_error'] = 'Delete failed: ' . $e->getMessage();
}

redirect('index.php');

