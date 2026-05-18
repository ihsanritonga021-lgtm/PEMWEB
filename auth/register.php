<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../index.php?page=register');
}

$username = trim((string)($_POST['username'] ?? ''));
$password = (string)($_POST['password'] ?? '');
$confirm  = (string)($_POST['confirm_password'] ?? '');


// 🔴 VALIDASI INPUT
if ($username === '' || $password === '' || $confirm === '') {
    $_SESSION['register_error'] = 'All fields are required.';
    redirect('../index.php?page=register');
}

if (strlen($password) < 6) {
    $_SESSION['register_error'] = 'Password must be at least 6 characters.';
    redirect('../index.php?page=register');
}

if ($password !== $confirm) {
    $_SESSION['register_error'] = 'Password confirmation does not match.';
    redirect('../index.php?page=register');
}


// 🔴 CEK USERNAME SUDAH ADA ATAU BELUM
$sql = 'SELECT id FROM users WHERE username = :username LIMIT 1';
$stmt = db()->prepare($sql);
$stmt->execute([':username' => $username]);

if ($stmt->fetch()) {
    $_SESSION['register_error'] = 'Username already exists.';
    redirect('../index.php?page=register');
}


// 🔐 HASH PASSWORD
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);


// 💾 INSERT USER BARU
$sql = 'INSERT INTO users (username, password, role) VALUES (:username, :password, :role)';
$stmt = db()->prepare($sql);

$stmt->execute([
    ':username' => $username,
    ':password' => $hashedPassword,
    ':role'     => 'user' // default role
]);

$_SESSION['register_success'] = 'Registration successful. Please login.';
redirect('../index.php?page=login');