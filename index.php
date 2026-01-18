<?php
session_start();
if (isset($_SESSION['user'])) {
    // redirect based on role
    if ($_SESSION['user']['role'] === 'admin') header('Location: admin/dashboard.php');
    else header('Location: student/dashboard.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LibraryMS - Login</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <main class="login-page">
    <div class="login-card">
      <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:1rem">
        <img src="/library_management/assets/logo/library.svg" alt="LibraryMS" class="login-logo" />
        <div>
          <h2 style="margin:0">LibraryMS</h2>
          <div class="muted" style="font-size:.9rem">Admin / Student Portal</div>
        </div>
      </div>
      <form method="post" action="login.php">
        <?php if (isset($_SESSION['login_error'])): ?>
          <div class="error" style="color:#c0392b;margin-bottom:.5rem"><?php echo htmlspecialchars($_SESSION['login_error']); unset($_SESSION['login_error']); ?></div>
        <?php endif; ?>
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Sign In</button>
      </form>
    </div>
  </main>
  <script src="assets/js/main.js"></script>
</body>
</html>
