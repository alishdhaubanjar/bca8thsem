<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}
require_once __DIR__ . '/../supabase.php';

// support filtering by status via ?status=requested|borrowed|returned
$filter = $_GET['status'] ?? '';
$query = '';
if (in_array($filter, ['requested','borrowed','returned'])) {
  $query = 'status=eq.' . urlencode($filter);
}
$res = supabase_get('transactions', $query);
$txs = is_array($res['body']) ? $res['body'] : [];

// helper to fetch linked book/user
function fetch_book($id) {
    if (!$id) return null;
    $r = supabase_get('books', 'id=eq.' . urlencode($id));
    return isset($r['body'][0]) ? $r['body'][0] : null;
}
function fetch_user($id) {
    if (!$id) return null;
    $r = supabase_get('users', 'id=eq.' . urlencode($id));
    return isset($r['body'][0]) ? $r['body'][0] : null;
}

?>
<!doctype html>
<html>
<?php $pageTitle = 'Transactions'; require_once __DIR__ . '/../partials/head.php'; ?>
<body>
<?php require_once __DIR__ . '/../partials/nav.php'; ?>
  <main class="main">
    <div class="topbar-mobile">
      <button id="nav-toggle" class="nav-toggle">☰</button>
      <div class="user"><div class="avatar"><?php echo strtoupper(substr($_SESSION['user']['name'],0,1)); ?></div><div class="user-name"><?php echo htmlspecialchars($_SESSION['user']['name']); ?></div></div>
    </div>
    <header class="page-header">
      <div>
        <h1>Transactions</h1>
        <div class="page-sub">Approve requests and mark returns</div>
      </div>
      <div>
        <div style="display:flex;gap:.5rem;align-items:center">
          <a class="btn <?php echo $filter==''? 'active':'';?>" href="transactions.php">All</a>
          <a class="btn <?php echo $filter=='requested'? 'active':'';?>" href="transactions.php?status=requested">Requested</a>
          <a class="btn <?php echo $filter=='borrowed'? 'active':'';?>" href="transactions.php?status=borrowed">Borrowed</a>
          <a class="btn <?php echo $filter=='returned'? 'active':'';?>" href="transactions.php?status=returned">Returned</a>
        </div>
      </div>
    </header>

    <?php if (!empty($_SESSION['flash'])): ?>
      <div id="php-flash" style="display:none"><?php echo htmlspecialchars($_SESSION['flash']); unset($_SESSION['flash']); ?></div>
    <?php endif; ?>

    <section>
      <table class="table">
        <thead><tr><th>Book</th><th>Student</th><th>Borrow Date</th><th>Due Date</th><th>Return Date</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($txs as $t):
            $book = fetch_book($t['book_id'] ?? null);
            $user = fetch_user($t['user_id'] ?? null);
        ?>
          <tr>
            <td><?php echo htmlspecialchars($book['title'] ?? '—'); ?></td>
            <td><?php echo htmlspecialchars($user['name'] ?? ($t['user_id'] ?? '—')); ?><div class="muted" style="font-size:.85rem"><?php echo htmlspecialchars($user['email'] ?? ''); ?></div></td>
            <td><?php echo htmlspecialchars($t['borrow_date'] ?? '—'); ?></td>
            <td><?php echo htmlspecialchars($t['due_date'] ?? '—'); ?></td>
            <td><?php echo htmlspecialchars($t['return_date'] ?? '—'); ?></td>
            <td><?php echo htmlspecialchars($t['status'] ?? '—'); ?></td>
            <td>
              <?php if (($t['status'] ?? '') === 'requested'): ?>
                <button class="btn approve-btn" data-id="<?php echo htmlspecialchars($t['id']); ?>" data-book="<?php echo htmlspecialchars($t['book_id']); ?>">Approve</button>
              <?php elseif (($t['status'] ?? '') === 'borrowed' || ($t['status'] ?? '') === 'return_requested'): ?>
                <form style="display:inline" method="post" action="transaction_return.php">
                  <input type="hidden" name="id" value="<?php echo htmlspecialchars($t['id']); ?>">
                  <button class="btn ghost" type="submit">Mark Returned</button>
                </form>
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

  <!-- Approve modal -->
  <div id="approve-modal" style="display:none;position:fixed;inset:0;align-items:center;justify-content:center;z-index:60">
    <div style="background:rgba(0,0,0,0.4);position:absolute;inset:0"></div>
    <div style="position:relative;z-index:61;background:#fff;padding:1.25rem;border-radius:12px;max-width:480px;margin:0 1rem">
      <h3 style="margin-top:0">Approve Request</h3>
      <form id="approve-form" method="post" action="transaction_approve.php">
        <input type="hidden" name="id" id="approve-id">
        <label>Borrow Date</label>
        <input type="date" name="borrow_date" id="approve-borrow">
        <label>Due Date</label>
        <input type="date" name="due_date" id="approve-due" required>
        <div style="display:flex;gap:.5rem;justify-content:flex-end;margin-top:.75rem">
          <button type="button" id="approve-cancel" class="btn ghost">Cancel</button>
          <button type="submit" class="btn">Approve</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
