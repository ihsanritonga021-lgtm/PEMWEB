<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../index.php?page=login');
}

$username = trim((string)($_POST['username'] ?? ''));
$password = (string)($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    $_SESSION['login_error'] = 'Please enter username and password.';
    redirect('../index.php?page=login');
}

$sql = 'SELECT id, username, password, role FROM users WHERE username = :username LIMIT 1';
$stmt = db()->prepare($sql);
$stmt->execute([':username' => $username]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, (string)$user['password'])) {
    $_SESSION['login_error'] = 'Invalid username or password.';
    redirect('../index.php?page=login');
}

$_SESSION['user'] = (string)$user['username'];
$_SESSION['role'] = (string)$user['role'];
$_SESSION['user_id'] = (int)$user['id'];

redirect('../index.php');

