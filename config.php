<?php
declare(strict_types=1);

// =========================
// Database configuration
// =========================
// IMPORTANT:
// - Update these values to match your MySQL setup.
// - The app uses PDO + prepared statements.

define('DB_HOST', 'localhost');
define('DB_NAME', 'tugas1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function require_login(string $loginUrl): void
{
    // Pages that call this helper must already have session_start().
    if (!isset($_SESSION['user'])) {
        redirect($loginUrl);
    }
}

function uploads_dir(): string
{
    return __DIR__ . '/uploads';
}

function set_flash(string $type, string $message): void
{
    // Requires session_start() by caller.
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    // Requires session_start() by caller.
    if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

