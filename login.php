<?php
session_start();
require_once __DIR__ . '/supabase.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// fetch user by email (auto-detect role)
$res = supabase_get('users', 'email=eq.' . urlencode($email));
if (!isset($res['body']) || !is_array($res['body']) || count($res['body']) === 0) {
    $_SESSION['login_error'] = 'Invalid credentials';
    header('Location: index.php');
    exit;
}

// In case of multiple accounts with same email, pick the first
$user = $res['body'][0];

// verify password (passwords are hashed by seed script)
if (!isset($user['password']) || !password_verify($password, $user['password'])) {
    $_SESSION['login_error'] = 'Invalid credentials';
    header('Location: index.php');
    exit;
}

// set session
$_SESSION['user'] = [
    'id' => $user['id'],
    'name' => $user['name'],
    'email' => $user['email'],
    'role' => $user['role'] ?? 'student'
];

if ($_SESSION['user']['role'] === 'admin') header('Location: admin/dashboard.php');
else header('Location: student/dashboard.php');
exit;
