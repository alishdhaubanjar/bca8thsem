<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header('Location: ../index.php');
    exit;
}
require_once __DIR__ . '/../supabase.php';

$user_id = $_SESSION['user']['id'];
$res = supabase_get('transactions', 'user_id=eq.' . urlencode($user_id));
$txs = is_array($res['body']) ? $res['body'] : [];

function fetch_book($id) {
    if (!$id) return null;
    $r = supabase_get('books', 'id=eq.' . urlencode($id));
    return isset($r['body'][0]) ? $r['body'][0] : null;
}

?>
<!doctype html>
<html>
<?php $pageTitle = 'My Requests'; require_once __DIR__ . '/../partials/head.php'; ?>
<body>
<?php require_once __DIR__ . '/../partials/nav.php'; ?>
  <main class="main">
    <div class="topbar-mobile">
      <button id="nav-toggle" class="nav-toggle">☰</button>
      <div class="user"><div class="avatar"><?php echo strtoupper(substr($_SESSION['user']['name'],0,1)); ?></div><div class="user-name"><?php echo htmlspecialchars($_SESSION['user']['name']); ?></div></div>
    </div>
    <header class="page-header">
      <div>
        <h1>My Requests</h1>
        <div class="page-sub">View your borrow requests and history</div>
      </div>
    </header>

    <section>
      <table class="table">
        <thead><tr><th>Book</th><th>Borrow Date</th><th>Due Date</th><th>Return Date</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($txs as $t):
          $book = fetch_book($t['book_id'] ?? null);
        ?>
          <tr>
            <td><?php echo htmlspecialchars($book['title'] ?? '—'); ?></td>
            <td><?php echo htmlspecialchars($t['borrow_date'] ?? '—'); ?></td>
            <td><?php echo htmlspecialchars($t['due_date'] ?? '—'); ?></td>
            <td><?php echo htmlspecialchars($t['return_date'] ?? '—'); ?></td>
            <td><?php echo htmlspecialchars($t['status'] ?? '—'); ?></td>
            <td>
              <?php if (($t['status'] ?? '') === 'requested'): ?>
                <form method="post" action="cancel_request.php" style="display:inline">
                  <input type="hidden" name="id" value="<?php echo htmlspecialchars($t['id']); ?>">
                  <button class="btn ghost" type="submit" onclick="return confirm('Cancel this request?')">Cancel</button>
                </form>
              <?php elseif (($t['status'] ?? '') === 'borrowed'): ?>
                <form method="post" action="request_return.php" style="display:inline">
                  <input type="hidden" name="id" value="<?php echo htmlspecialchars($t['id']); ?>">
                  <button class="btn" type="submit">Request Return</button>
                </form>
              <?php elseif (($t['status'] ?? '') === 'return_requested'): ?>
                <span class="muted">Return requested</span>
              <?php else: ?>
                —
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </section>
  </main>
</body>
</html>
