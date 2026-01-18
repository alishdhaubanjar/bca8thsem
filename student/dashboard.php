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
  // only allow specific keys to avoid injection
  $allowed = ['title','author','available_count'];
  if (in_array($sort, $allowed)) {
    $booksList = merge_sort_books($booksList, $sort);
  }
}

// recommendations based on query or top category
$recommendations = recommend_books($booksList, null, 5);

?>
<!doctype html>
<html>
<?php $pageTitle = 'Student Dashboard'; require_once __DIR__ . '/../partials/head.php'; ?>
<body>
<?php require_once __DIR__ . '/../partials/nav.php'; ?>
  <main class="main">
    <!-- topbar mobile is rendered from partial -->
    <header class="page-header">
      <div>
        <h1>Student Portal</h1>
        <div class="page-sub">Welcome, <?php echo htmlspecialchars($_SESSION['user']['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></div>
      </div>
      <div>
        <a class="btn" href="transactions.php">My Requests</a>
      </div>
    </header>
    <div class="topbar">
      <div style="flex:1">
        <p class="muted">Explore curated recommendations below. To browse all books, go to the Books page.</p>
      </div>
      <div>
        <a class="btn" href="books.php">Browse Books</a>
      </div>
    </div>
    <section>
      <?php if (!empty($recommendations)): ?>
      <h2>Recommended for you</h2>
      <div class="grid">
        <?php foreach ($recommendations as $b): ?>
          <div class="book-card">
            <h3><?php echo htmlspecialchars($b['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h3>
            <p><?php echo htmlspecialchars($b['author'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Available:</strong> <?php echo htmlspecialchars($b['available_count'] ?? 0, ENT_QUOTES, 'UTF-8'); ?></p>
            <form method="post" action="../request_book.php">
              <input type="hidden" name="book_id" value="<?php echo htmlspecialchars($b['id'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
              <button type="submit">Request Book</button>
            </form>
          </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <!-- Catalog moved to student/books.php -->
    </section>
  </main>
</body>
</html>
