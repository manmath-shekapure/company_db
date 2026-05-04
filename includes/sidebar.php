<?php
$current = basename($_SERVER['PHP_SELF']);
$depth   = substr_count($_SERVER['PHP_SELF'], '/') - 2;
$base    = str_repeat('../', $depth);
$pages   = [
  'dashboard'    => ['dashboard.php'],
  'company'      => ['company.php','add_company.php','edit_company.php'],
  'transactions' => ['transactions.php','add_transaction.php','edit_transaction.php'],
  'users'        => ['users.php','add_user.php','edit_user.php'],
  'goals'        => ['goals.php','add_goal.php','edit_goal.php'],
  'category'     => ['category.php','add_category.php','edit_category.php'],
  'settings'     => ['settings.php'],
];
function isActive($key, $current, $pages){ return in_array($current, $pages[$key]) ? 'active' : ''; }
?>
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-logo"><i class="bi bi-building-fill"></i></div>
    <h5>CompanyPanel</h5>
    <small>Admin Dashboard</small>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section-label">Main</div>
    <a href="<?=$base?>dashboard.php" class="nav-item <?=isActive('dashboard',$current,$pages)?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="<?=$base?>company.php" class="nav-item <?=isActive('company',$current,$pages)?>"><i class="bi bi-buildings"></i> Companies</a>
    <a href="<?=$base?>transactions.php" class="nav-item <?=isActive('transactions',$current,$pages)?>"><i class="bi bi-arrow-left-right"></i> Transactions</a>
    <a href="<?=$base?>users.php" class="nav-item <?=isActive('users',$current,$pages)?>"><i class="bi bi-people"></i> Users</a>
    <div class="nav-section-label">Finance</div>
    <a href="<?=$base?>goals.php" class="nav-item <?=isActive('goals',$current,$pages)?>"><i class="bi bi-trophy"></i> Goals</a>
    <a href="<?=$base?>category.php" class="nav-item <?=isActive('category',$current,$pages)?>"><i class="bi bi-tags"></i> Categories</a>
    <div class="nav-section-label">System</div>
    <a href="<?=$base?>settings.php" class="nav-item <?=isActive('settings',$current,$pages)?>"><i class="bi bi-gear"></i> Settings</a>
    <a href="<?=$base?>auth/logout.php" class="nav-item danger"><i class="bi bi-box-arrow-left"></i> Logout</a>
  </nav>
  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="user-avatar"><?=strtoupper(substr($_SESSION['email']??'A',0,1))?></div>
      <div class="user-info">
        <div class="user-name"><?=htmlspecialchars($_SESSION['name']??$_SESSION['email']??'Admin')?></div>
        <div class="user-role"><?=ucfirst($_SESSION['role']??'Administrator')?></div>
      </div>
    </div>
  </div>
</aside>
<div class="main-wrap">
