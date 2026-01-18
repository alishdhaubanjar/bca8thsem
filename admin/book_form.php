<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}
require_once __DIR__ . '/../supabase.php';

$id = $_GET['id'] ?? null;
$book = null;
if ($id) {
    $res = supabase_get('books', 'id=eq.' . urlencode($id));
    if (isset($res['body'][0])) $book = $res['body'][0];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'title' => $_POST['title'] ?? '',
        'author' => $_POST['author'] ?? '',
        'isbn' => $_POST['isbn'] ?? '',
        'publisher' => $_POST['publisher'] ?? '',
        'year' => $_POST['year'] ? intval($_POST['year']) : null,
        'category' => $_POST['category'] ?? '',
        'total_count' => $_POST['total_count'] ? intval($_POST['total_count']) : 1,
        'available_count' => $_POST['available_count'] ? intval($_POST['available_count']) : 1,
        'description' => $_POST['description'] ?? ''
    ];

    if (!empty($_POST['id'])) {
        $id = $_POST['id'];
        supabase_patch('books', 'id=eq.' . urlencode($id), $data);
    } else {
        supabase_post('books', $data);
    }
    header('Location: books.php');
    exit;
}

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $book ? 'Edit' : 'Add'; ?> Book</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <nav class="sidebar">
    <div class="logo">LibraryMS</div>
    <ul>
      <li><a href="dashboard.php">Dashboard</a></li>
      <li><a href="books.php">Books</a></li>
      <li><a href="members.php">Members</a></li>
      <li><a href="../logout.php">Logout</a></li>
    </ul>
  </nav>
  <main class="main">
    <div class="topbar-mobile">
      <button id="nav-toggle" class="nav-toggle">☰</button>
      <div class="user"><div class="avatar"><?php echo strtoupper(substr($_SESSION['user']['name'],0,1)); ?></div><div class="user-name"><?php echo htmlspecialchars($_SESSION['user']['name']); ?></div></div>
    </div>
    <header style="margin-top:.5rem"><h1><?php echo $book ? 'Edit' : 'Add'; ?> Book</h1></header>
    <form method="post">
      <input type="hidden" name="id" value="<?php echo htmlspecialchars($book['id'] ?? '') ?>">
      <label>Title</label>
      <input name="title" required value="<?php echo htmlspecialchars($book['title'] ?? '') ?>">
      <label>Author</label>
      <input name="author" value="<?php echo htmlspecialchars($book['author'] ?? '') ?>">
      <label>ISBN</label>
      <input name="isbn" value="<?php echo htmlspecialchars($book['isbn'] ?? '') ?>">
      <label>Publisher</label>
      <input name="publisher" value="<?php echo htmlspecialchars($book['publisher'] ?? '') ?>">
      <label>Year</label>
      <input name="year" value="<?php echo htmlspecialchars($book['year'] ?? '') ?>">
      <label>Category</label>
      <input name="category" value="<?php echo htmlspecialchars($book['category'] ?? '') ?>">
      <label>Total Count</label>
      <input name="total_count" value="<?php echo htmlspecialchars($book['total_count'] ?? 1) ?>">
      <label>Available Count</label>
      <input name="available_count" value="<?php echo htmlspecialchars($book['available_count'] ?? 1) ?>">
      <label>Description</label>
      <textarea name="description"><?php echo htmlspecialchars($book['description'] ?? '') ?></textarea>
      <button type="submit"><?php echo $book ? 'Update' : 'Create' ?></button>
    </form>
  </main>
</body>
</html>
