<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}
require_once __DIR__ . '/../supabase.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: transactions.php');
    exit;
}
$id = $_POST['id'] ?? null;
if (!$id) {
    $_SESSION['flash'] = 'Invalid transaction ID';
    header('Location: transactions.php');
    exit;
}

$r = supabase_get('transactions', 'id=eq.' . urlencode($id));
if (empty($r['body'][0])) {
    $_SESSION['flash'] = 'Transaction not found';
    header('Location: transactions.php');
    exit;
}
$tx = $r['body'][0];

$book_id = $tx['book_id'] ?? null;

// Mark return date and status
$today = date('Y-m-d');
supabase_patch('transactions', 'id=eq.' . urlencode($id), ['return_date' => $today, 'status' => 'returned']);

if ($book_id) {
    $b = supabase_get('books', 'id=eq.' . urlencode($book_id));
    if (!empty($b['body'][0])) {
        $book = $b['body'][0];
        $available = intval($book['available_count'] ?? 0);
        supabase_patch('books', 'id=eq.' . urlencode($book_id), ['available_count' => $available + 1]);
    }
}

$_SESSION['flash'] = 'Transaction marked as returned and availability updated';
header('Location: transactions.php');
exit;
