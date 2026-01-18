<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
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
    header('Location: transactions.php');
    exit;
}

$r = supabase_get('transactions', 'id=eq.' . urlencode($id));
if (empty($r['body'][0])) {
    header('Location: transactions.php');
    exit;
}
$tx = $r['body'][0];
if (($tx['user_id'] ?? '') !== $_SESSION['user']['id'] || ($tx['status'] ?? '') !== 'borrowed') {
    header('Location: transactions.php');
    exit;
}

// set status to return_requested so admin can process
supabase_patch('transactions', 'id=eq.' . urlencode($id), ['status' => 'return_requested']);

header('Location: transactions.php');
exit;
