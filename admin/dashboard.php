<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}
require_once __DIR__ . '/../supabase.php';

$books = supabase_get('books');
$members = supabase_get('users', 'role=eq.student');
$pending_res = supabase_get('transactions', 'status=eq.requested');
$pending_count = is_array($pending_res['body']) ? count($pending_res['body']) : 0;

?>
<!doctype html>
<html>
<?php $pageTitle = 'Admin Dashboard'; require_once __DIR__ . '/../partials/head.php'; ?>
<body>
<?php require_once __DIR__ . '/../partials/nav.php'; ?>
  <style>.dashboard-cards{display:flex;gap:1rem}.card{padding:1rem;background:#fff;border-radius:8px;flex:1}</style>
  <main class="main">
    <div class="topbar-mobile">
      <button id="nav-toggle" class="nav-toggle">☰</button>
      <div class="user"><div class="avatar"><?php echo strtoupper(substr($_SESSION['user']['name'],0,1)); ?></div><div class="user-name"><?php echo htmlspecialchars($_SESSION['user']['name']); ?></div></div>
    </div>
    <header class="page-header">
      <div>
        <h1>Dashboard</h1>
        <div class="page-sub">Overview of library activity</div>
      </div>
      <div>
        <a class="btn" href="books.php">Manage Books</a>
      </div>
    </header>
    <section class="card-row">
      <div class="card"><strong>Total Books</strong>
        <div style="font-size:1.6rem;margin-top:.5rem"><?php echo is_array($books['body'])?count($books['body']):0; ?></div>
        <div class="muted">in collection</div>
      </div>
      <div class="card"><strong>Active Members</strong>
        <div style="font-size:1.6rem;margin-top:.5rem"><?php echo is_array($members['body'])?count($members['body']):0; ?></div>
        <div class="muted">registered users</div>
      </div>
      <div class="card"><strong>Pending Requests</strong>
        <div style="font-size:1.6rem;margin-top:.5rem"><?php echo $pending_count; ?></div>
        <div class="muted"><a href="transactions.php?status=requested">View requests</a></div>
      </div>
    </section>
    <?php if (!empty($_SESSION['flash'])): ?>
      <div id="php-flash" style="display:none"><?php echo htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?></div>
    <?php endif; ?>
  </main>
</body>
</html>
