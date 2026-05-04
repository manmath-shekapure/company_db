<?php
include("includes/auth_check.php"); include("includes/db.php");
if(isset($_GET['delete'])){ mysqli_query($conn,"DELETE FROM transactions WHERE transaction_id=".intval($_GET['delete'])); header("Location: transactions.php?msg=deleted"); exit; }
include("includes/header.php"); include("includes/sidebar.php");
$res=mysqli_query($conn,"SELECT t.*,c.name AS cname FROM transactions t LEFT JOIN company c ON t.company_id=c.company_id ORDER BY t.transaction_id DESC");
?>
<div class="topbar">
  <div class="topbar-left"><h4>Transactions</h4><p>Track all income and expenses</p></div>
  <div class="topbar-right"><a href="add_transaction.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Add Transaction</a></div>
</div>
<div class="page-content fade-in">
  <?php if(isset($_GET['msg'])):?>
    <?php if($_GET['msg']==='added'):?><div class="alert-success"><i class="bi bi-check-circle-fill"></i> Transaction added!</div><?php endif;?>
    <?php if($_GET['msg']==='updated'):?><div class="alert-success"><i class="bi bi-check-circle-fill"></i> Transaction updated!</div><?php endif;?>
    <?php if($_GET['msg']==='deleted'):?><div class="alert-info"><i class="bi bi-info-circle-fill"></i> Transaction deleted.</div><?php endif;?>
  <?php endif;?>
  <div class="section-card">
    <div class="section-header"><div class="section-title"><i class="bi bi-arrow-left-right"></i> All Transactions</div><span class="badge badge-accent"><?=mysqli_num_rows($res)?> Records</span></div>
    <table class="data-table"><thead><tr><th>ID</th><th>Type</th><th>Amount</th><th>Company</th><th>Payment</th><th>Status</th><th>Date</th><th>Description</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if(mysqli_num_rows($res)===0):?><tr><td colspan="9"><div class="empty-state"><i class="bi bi-inbox"></i><p>No transactions yet.</p></div></td></tr>
    <?php else: while($r=mysqli_fetch_assoc($res)):?>
    <tr>
      <td><span class="id-chip">#<?=$r['transaction_id']?></span></td>
      <td><?=$r['transaction_type']==='income'?'<span class="badge badge-green"><i class="bi bi-arrow-up"></i> Income</span>':'<span class="badge badge-red"><i class="bi bi-arrow-down"></i> Expense</span>'?></td>
      <td><strong>₹ <?=number_format($r['amount'],2)?></strong></td>
      <td><?=htmlspecialchars($r['cname']??'—')?></td>
      <td><?php $pm=$r['payment_method']??''; echo $pm?'<span class="badge badge-blue">'.ucfirst($pm).'</span>':'—';?></td>
      <td><?php $st=$r['status']??''; $cls=['completed'=>'badge-green','pending'=>'badge-amber','failed'=>'badge-red']; echo $st?'<span class="badge '.($cls[$st]??'badge-accent').'">'.ucfirst($st).'</span>':'—';?></td>
      <td><?=htmlspecialchars($r['transaction_date'])?></td>
      <td><?=htmlspecialchars($r['description']??'—')?></td>
      <td><div class="action-btns">
        <a href="edit_transaction.php?id=<?=$r['transaction_id']?>" class="btn btn-secondary btn-xs"><i class="bi bi-pencil"></i></a>
        <a href="transactions.php?delete=<?=$r['transaction_id']?>" class="btn btn-danger btn-xs" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a>
      </div></td>
    </tr>
    <?php endwhile; endif;?>
    </tbody></table>
  </div>
</div>
<?php include("includes/footer.php"); ?>
