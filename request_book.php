<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header('Location: index.php');
    exit;
}
require_once __DIR__ . '/supabase.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: student/dashboard.php');
    exit;
}
$book_id = $_POST['book_id'] ?? null;
if (!$book_id) {
    header('Location: student/dashboard.php');
    exit;
}

$tx = [
    'book_id' => $book_id,
    'user_id' => $_SESSION['user']['id'],
    'borrow_date' => date('Y-m-d'),
    'due_date' => date('Y-m-d', strtotime('+14 days')),
    'status' => 'requested'
];
supabase_post('transactions', $tx);

header('Location: student/dashboard.php');
exit;
