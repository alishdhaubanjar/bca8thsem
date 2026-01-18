<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}
require_once __DIR__ . '/../supabase.php';

$members = supabase_get('users', 'role=eq.student');

?>
<!doctype html>
<html>
<?php $pageTitle = 'Members'; require_once __DIR__ . '/../partials/head.php'; ?>
<body>
<?php require_once __DIR__ . '/../partials/nav.php'; ?>
  <main class="main">
    <div class="topbar-mobile">
      <button id="nav-toggle" class="nav-toggle">☰</button>
      <div class="user"><div class="avatar"><?php echo strtoupper(substr($_SESSION['user']['name'],0,1)); ?></div><div class="user-name"><?php echo htmlspecialchars($_SESSION['user']['name']); ?></div></div>
    </div>
    <header class="page-header">
      <div>
        <h1>Members</h1>
        <div class="page-sub">Manage registered students and admins</div>
      </div>
      <div>
        <a class="btn" href="member_form.php">+ Add Member</a>
      </div>
    </header>
    <div class="topbar">
      <div class="search"><input type="search" placeholder="Search by name or student ID..." data-target=".table"></div>
    </div>
    <section>
      <table class="table">
        <thead><tr><th>Name</th><th>Email</th><th>Student ID</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if (is_array($members['body'])): foreach ($members['body'] as $m): ?>
          <tr>
            <td><?php echo htmlspecialchars($m['name']); ?></td>
            <td><?php echo htmlspecialchars($m['email']); ?></td>
            <td><?php echo htmlspecialchars($m['student_id'] ?? ''); ?></td>
            <td>
              <a href="member_form.php?id=<?php echo urlencode($m['id']); ?>">Edit</a> |
              <a href="member_delete.php?id=<?php echo urlencode($m['id']); ?>" onclick="return confirm('Delete this member?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </section>
  </main>
</body>
</html>
