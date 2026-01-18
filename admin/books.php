<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}
require_once __DIR__ . '/../supabase.php';

$books = supabase_get('books');

?>
<!doctype html>
<html>
<?php $pageTitle = 'Manage Books'; require_once __DIR__ . '/../partials/head.php'; ?>
<body>
<?php require_once __DIR__ . '/../partials/nav.php'; ?>
  <main class="main">
    <div class="topbar-mobile">
      <button id="nav-toggle" class="nav-toggle">☰</button>
      <div class="user"><div class="avatar"><?php echo strtoupper(substr($_SESSION['user']['name'],0,1)); ?></div><div class="user-name"><?php echo htmlspecialchars($_SESSION['user']['name']); ?></div></div>
    </div>
    <header class="page-header">
      <div>
        <h1>Books</h1>
        <div class="page-sub">Manage library book inventory</div>
      </div>
      <div>
        <a class="btn" href="book_form.php">+ Add Book</a>
      </div>
    </header>
    <div class="topbar">
      <div class="search"><input type="search" placeholder="Search by title, author, or ISBN..." data-target=".grid"></div>
      <a class="btn ghost" href="books.php">All</a>
    </div>
    <section>
      <div class="grid">
      <?php if (is_array($books['body'])): foreach ($books['body'] as $b): ?>
        <div class="book-card">
          <h3><?php echo htmlspecialchars($b['title']); ?></h3>
          <p><?php echo htmlspecialchars($b['author'] ?? ''); ?></p>
          <p><strong>Available:</strong> <?php echo htmlspecialchars($b['available_count'] ?? 0); ?></p>
          <div style="margin-top:.6rem">
            <a href="book_form.php?id=<?php echo urlencode($b['id']); ?>">Edit</a> |
            <a href="book_delete.php?id=<?php echo urlencode($b['id']); ?>" onclick="return confirm('Delete this book?')">Delete</a>
          </div>
        </div>
      <?php endforeach; endif; ?>
      </div>
    </section>
  </main>
</body>
</html>
