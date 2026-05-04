<?php
include("includes/auth_check.php"); include("includes/db.php");
include("includes/header.php");     include("includes/sidebar.php");
$income  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(amount),0) AS t FROM transactions WHERE transaction_type='income'"))['t'];
$expense = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(amount),0) AS t FROM transactions WHERE transaction_type='expense'"))['t'];
$net     = $income - $expense;
$cos     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS t FROM company WHERE status='active'"))['t'];
$txs     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS t FROM transactions"))['t'];
$usrs    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS t FROM users WHERE status='active'"))['t'];
$goals   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS t FROM goals WHERE status='active'"))['t'];
$recent  = mysqli_query($conn,"SELECT t.*,c.name AS cname FROM transactions t LEFT JOIN company c ON t.company_id=c.company_id ORDER BY t.transaction_id DESC LIMIT 6");
?>
<div class="topbar">
  <div class="topbar-left"><h4>Dashboard</h4><p>Welcome, <?=htmlspecialchars($_SESSION['name']??$_SESSION['email']??'Admin')?></p></div>
  <div class="topbar-right"><a href="add_transaction.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Add Transaction</a></div>
</div>
<div class="page-content fade-in">
  <div class="stats-grid">
    <div class="stat-card green"><div class="stat-icon"><i class="bi bi-graph-up-arrow"></i></div><div class="stat-label">Total Income</div><div class="stat-value">₹ <?=number_format($income,2)?></div><div class="stat-sub">All time earnings</div></div>
    <div class="stat-card red"><div class="stat-icon"><i class="bi bi-graph-down-arrow"></i></div><div class="stat-label">Total Expenses</div><div class="stat-value">₹ <?=number_format($expense,2)?></div><div class="stat-sub">All time spending</div></div>
    <div class="stat-card accent"><div class="stat-icon"><i class="bi bi-buildings"></i></div><div class="stat-label">Companies</div><div class="stat-value"><?=$cos?></div><div class="stat-sub">Active companies</div></div>
    <div class="stat-card amber"><div class="stat-icon"><i class="bi bi-receipt"></i></div><div class="stat-label">Transactions</div><div class="stat-value"><?=$txs?></div><div class="stat-sub">Total recorded</div></div>
    <div class="stat-card green"><div class="stat-icon"><i class="bi bi-people"></i></div><div class="stat-label">Active Users</div><div class="stat-value"><?=$usrs?></div><div class="stat-sub">System users</div></div>
    <div class="stat-card accent"><div class="stat-icon"><i class="bi bi-trophy"></i></div><div class="stat-label">Active Goals</div><div class="stat-value"><?=$goals?></div><div class="stat-sub">In progress</div></div>
  </div>
  <div class="balance-bar">
    <div><div class="balance-label">Net Balance</div><small style="color:var(--text-muted)">Income − Expenses</small></div>
    <div class="balance-value" style="color:<?=$net>=0?'var(--green)':'var(--red)'?>"><?=$net>=0?'+':''?>₹ <?=number_format($net,2)?></div>
  </div>
  <div class="section-card">
    <div class="section-header">
      <div class="section-title"><i class="bi bi-clock-history"></i> Recent Transactions</div>
      <a href="transactions.php" class="btn btn-secondary btn-sm">View All <i class="bi bi-arrow-right"></i></a>
    </div>
    <table class="data-table"><thead><tr><th>ID</th><th>Type</th><th>Amount</th><th>Company</th><th>Date</th><th>Description</th></tr></thead>
    <tbody>
    <?php if(mysqli_num_rows($recent)===0):?><tr><td colspan="6"><div class="empty-state"><i class="bi bi-inbox"></i><p>No transactions yet</p></div></td></tr>
    <?php else: while($r=mysqli_fetch_assoc($recent)):?>
    <tr>
      <td><span class="id-chip">#<?=$r['transaction_id']?></span></td>
      <td><?=$r['transaction_type']==='income'?'<span class="badge badge-green"><i class="bi bi-arrow-up"></i> Income</span>':'<span class="badge badge-red"><i class="bi bi-arrow-down"></i> Expense</span>'?></td>
      <td><strong>₹ <?=number_format($r['amount'],2)?></strong></td>
      <td><?=htmlspecialchars($r['cname']??'—')?></td>
      <td><?=htmlspecialchars($r['transaction_date'])?></td>
      <td><?=htmlspecialchars($r['description']??'—')?></td>
    </tr>
    <?php endwhile; endif;?>
    </tbody></table>
  </div>
</div>
<?php include("includes/footer.php"); ?>
