<?php
$role = $_SESSION['user']['role'] ?? 'student';
$name = $_SESSION['user']['name'] ?? '';
$current = basename($_SERVER['PHP_SELF']);

function _active($match) {
    global $current;
    return $current === $match ? 'active' : '';
}
?>
  <nav class="sidebar" aria-label="Main navigation">
      <div class="sidebar-top">
      <div class="logo">
        <img src="/library_management/assets/logo/library.svg" alt="LibraryMS" class="logo-img" />
        <span class="logo-text">LibraryMS</span>
      </div>
    </div>
    <ul class="nav-list">
      <?php if ($role === 'admin'): ?>
        <li class="nav-item"><a class="<?php echo _active('dashboard.php'); ?>" href="dashboard.php" data-label="Dashboard"><span class="nav-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5L12 4l9 5.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V9.5z"></path></svg>
            </span><span class="nav-label">Dashboard</span></a></li>
        <li class="nav-item"><a class="<?php echo _active('books.php'); ?>" href="books.php" data-label="Books"><span class="nav-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M4 6.5A2.5 2.5 0 0 1 6.5 4H20v16H6.5A2.5 2.5 0 0 1 4 17.5z"/></svg>
            </span><span class="nav-label">Books</span></a></li>
        <li class="nav-item"><a class="<?php echo _active('members.php'); ?>" href="members.php" data-label="Members"><span class="nav-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </span><span class="nav-label">Members</span></a></li>
        <li class="nav-item"><a class="<?php echo _active('transactions.php'); ?>" href="transactions.php" data-label="Transactions"><span class="nav-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.13-3.36L23 10"/><path d="M20.49 15a9 9 0 0 1-14.13 3.36L1 14"/></svg>
            </span><span class="nav-label">Transactions</span></a></li>
      <?php else: ?>
        <li class="nav-item"><a class="<?php echo _active('dashboard.php'); ?>" href="dashboard.php" data-label="Dashboard"><span class="nav-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9.5L12 4l9 5.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1V9.5z"></path></svg>
            </span><span class="nav-label">Dashboard</span></a></li>
        <li class="nav-item"><a class="<?php echo _active('books.php'); ?>" href="books.php" data-label="Books"><span class="nav-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M4 6.5A2.5 2.5 0 0 1 6.5 4H20v16H6.5A2.5 2.5 0 0 1 4 17.5z"/></svg>
            </span><span class="nav-label">Books</span></a></li>
        <li class="nav-item"><a class="<?php echo _active('transactions.php'); ?>" href="transactions.php" data-label="My Requests"><span class="nav-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            </span><span class="nav-label">My Requests</span></a></li>
      <?php endif; ?>
    </ul>

    <div class="sidebar-footer">
      <?php if (!empty($name)): ?>
        <div class="profile">
          <div class="avatar"><?php echo strtoupper(substr($name, 0, 1)); ?></div>
          <div class="profile-info">
            <div class="profile-name"><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="profile-role"><?php echo htmlspecialchars(ucfirst($role)); ?></div>
          </div>
        </div>
        <div class="footer-actions">
          <a class="btn ghost logout-btn" href="../logout.php">
            <span class="logout-icon">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            </span>
            <span class="logout-label">Logout</span>
          </a>
        </div>
      <?php else: ?>
        <div class="footer-login-links">
          <a class="btn ghost" href="../index.php?as=student">Student Login</a>
          <a class="btn ghost" href="../index.php?as=admin">Admin Login</a>
          <a class="btn ghost" href="../index.php?as=user">User Login</a>
        </div>
      <?php endif; ?>
    </div>
  </nav>
  <div class="topbar-mobile">
    <button id="nav-toggle" class="nav-toggle" aria-label="Toggle navigation">☰</button>
  </div>
