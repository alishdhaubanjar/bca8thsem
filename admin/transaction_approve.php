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
if (!$book_id) {
    $_SESSION['flash'] = 'Associated book missing';
    header('Location: transactions.php');
    exit;
}

$b = supabase_get('books', 'id=eq.' . urlencode($book_id));
if (empty($b['body'][0])) {
    $_SESSION['flash'] = 'Book record not found';
    header('Location: transactions.php');
    exit;
}
$book = $b['body'][0];
$available = intval($book['available_count'] ?? 0);
if ($available <= 0) {
    $_SESSION['flash'] = 'No available copies to approve this request';
    header('Location: transactions.php');
    exit;
}

// Approve: allow optional borrow_date and due_date from form (due_date required)
$borrow_date = $_POST['borrow_date'] ?? date('Y-m-d');
$due_date = $_POST['due_date'] ?? date('Y-m-d', strtotime('+14 days'));
if (empty($due_date)) {
    $_SESSION['flash'] = 'Due date is required';
    header('Location: transactions.php');
    exit;
}
supabase_patch('transactions', 'id=eq.' . urlencode($id), ['borrow_date' => $borrow_date, 'due_date' => $due_date, 'status' => 'borrowed']);

// decrement book available_count
supabase_patch('books', 'id=eq.' . urlencode($book_id), ['available_count' => max(0, $available - 1)]);

$_SESSION['flash'] = 'Request approved: borrow date set and availability updated';
header('Location: transactions.php');
exit;
