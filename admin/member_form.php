<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}
require_once __DIR__ . '/../supabase.php';

$id = $_GET['id'] ?? null;
$member = null;
if ($id) {
    $res = supabase_get('users', 'id=eq.' . urlencode($id));
    if (isset($res['body'][0])) $member = $res['body'][0];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => $_POST['name'] ?? '',
        'email' => $_POST['email'] ?? '',
        'student_id' => $_POST['student_id'] ?? '',
        'department' => $_POST['department'] ?? '',
        'role' => $_POST['role'] ?? 'student'
    ];
    if (!empty($_POST['password'])) {
        $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
    }

    if (!empty($_POST['id'])) {
        $id = $_POST['id'];
        supabase_patch('users', 'id=eq.' . urlencode($id), $data);
    } else {
        supabase_post('users', $data);
    }
    header('Location: members.php');
    exit;
}

?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $member ? 'Edit' : 'Add'; ?> Member</title>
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
    <header style="margin-top:.5rem"><h1><?php echo $member ? 'Edit' : 'Add'; ?> Member</h1></header>
    <form method="post">
      <input type="hidden" name="id" value="<?php echo htmlspecialchars($member['id'] ?? '') ?>">
      <label>Name</label>
      <input name="name" required value="<?php echo htmlspecialchars($member['name'] ?? '') ?>">
      <label>Email</label>
      <input name="email" required value="<?php echo htmlspecialchars($member['email'] ?? '') ?>">
      <label>Password <?php echo $member ? '(leave blank to keep current)' : ''; ?></label>
      <input name="password" type="password">
      <label>Student ID</label>
      <input name="student_id" value="<?php echo htmlspecialchars($member['student_id'] ?? '') ?>">
      <label>Department</label>
      <input name="department" value="<?php echo htmlspecialchars($member['department'] ?? '') ?>">
      <label>Role</label>
      <select name="role">
        <option value="student" <?php echo (!$member || ($member['role'] ?? '')==='student')?'selected':''; ?>>Student</option>
        <option value="admin" <?php echo ($member['role'] ?? '')==='admin'?'selected':''; ?>>Admin</option>
      </select>
      <button type="submit"><?php echo $member ? 'Update' : 'Create' ?></button>
    </form>
  </main>
</body>
</html>
