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

try {
    $stmt = db()->prepare('DELETE FROM level WHERE id = :id');
    $stmt->execute([':id' => $id]);
    set_flash('success', 'Jenjang berhasil dihapus.');
} catch (Throwable $e) {
    $_SESSION['level_error'] = 'Delete jenjang failed: ' . $e->getMessage();
}

redirect('index.php');

