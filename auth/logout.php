<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

session_unset();
session_destroy();

session_start();
require __DIR__ . '/../config.php';
set_flash('success', 'Logout berhasil.');

redirect('../index.php?page=home');

