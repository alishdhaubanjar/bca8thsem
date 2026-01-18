<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header('Location: ../index.php');
    exit;
}
require_once __DIR__ . '/../supabase.php';
require_once __DIR__ . '/../lib/algorithms.php';

$q = trim($_GET['q'] ?? '');
$sort = trim($_GET['sort'] ?? '');

$booksList = [];
$books = supabase_get('books');
if (is_array($books['body'])) $booksList = $books['body'];

if ($q !== '') {
    $booksList = filter_books_by_query($booksList, $q);
}
if ($sort !== '') {
    $allowed = ['title','author','available_count'];
    if (in_array($sort, $allowed)) {
        $booksList = merge_sort_books($booksList, $sort);
    }
}

?>
<!doctype html>
<html>
<?php $pageTitle = 'Books Catalog'; require_once __DIR__ . '/../partials/head.php'; ?>
<link rel="stylesheet" href="assets/css/style.css">
<body>
<?php require_once __DIR__ . '/../partials/nav.php'; ?>
  <main class="main">
    <!-- topbar mobile rendered by nav partial -->
    <header class="page-header">
      <div>
        <h1>Books Catalog</h1>
        <div class="page-sub">Search and request books from the library</div>
      </div>
    </header>

    <div class="topbar">
      <form method="get" action="books.php" style="display:flex;gap:8px;align-items:center">
        <input 
          type="search" 
          name="q" 
          placeholder="Search books by title, author, or ISBN..." 
          value="<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>" 
          style="width: 250px; height: 40px; font-size: 16px;"
        >
        <select name="sort">
          <option value="" <?php echo $sort === '' ? 'selected' : ''; ?>>Sort</option>
          <option value="title" <?php echo $sort === 'title' ? 'selected' : ''; ?>>Title</option>
          <option value="author" <?php echo $sort === 'author' ? 'selected' : ''; ?>>Author</option>
          <option value="available_count" <?php echo $sort === 'available_count' ? 'selected' : ''; ?>>Availability</option>
        </select>
        <button class="btn" type="submit">Apply</button>
      </form>
      <div><a class="btn ghost" href="books.php">All</a></div>
    </div>

    <section>
      <div class="grid">
        <?php if (is_array($booksList)): foreach ($booksList as $b): ?>
          <div class="book-card">
            <h3><?php echo htmlspecialchars($b['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h3>
            <p><?php echo htmlspecialchars($b['author'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
            <div class="book-meta">
              <p><strong>Available:</strong> <?php echo htmlspecialchars($b['available_count'] ?? 0, ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
            <div class="book-actions">
              <form method="post" action="../request_book.php">
                <input type="hidden" name="book_id" value="<?php echo htmlspecialchars($b['id'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                <button class="btn" type="submit">Request Book</button>
              </form>
            </div>
          </div>
        <?php endforeach; endif; ?>
      </div>
    </section>
  </main>
</body>
</html>
