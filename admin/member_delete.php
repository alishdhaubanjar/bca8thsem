<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}
require_once __DIR__ . '/../supabase.php';

$id = $_GET['id'] ?? null;
if ($id) {
    supabase_delete('users', 'id=eq.' . urlencode($id));
}
header('Location: members.php');
exit;
