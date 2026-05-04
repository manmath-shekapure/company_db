<?php
include("includes/auth_check.php"); include("includes/db.php");
include("includes/header.php"); include("includes/sidebar.php");
$companies = mysqli_query($conn,"SELECT company_id,name FROM company WHERE status='active' ORDER BY name");
$categories= mysqli_query($conn,"SELECT cat_id,cat_name,cat_type FROM category WHERE is_active=1 ORDER BY cat_name");
$error="";
if(isset($_POST['save'])){
  $f=function($v) use($conn){ return mysqli_real_escape_string($conn,trim($v)); };
  $type=$f($_POST['transaction_type']); $amount=floatval($_POST['amount']); $date=$f($_POST['transaction_date']);
  $desc=$f($_POST['description']); $company=intval($_POST['company_id']); $cat=intval($_POST['category_id']);
  $pay=$f($_POST['payment_method']); $status=$f($_POST['status']);
  if($type && $amount>0 && $date){
    $cid=$company?$company:'NULL'; $catid=$cat?$cat:'NULL'; $payval=$pay?"'$pay'":'NULL'; $stval=$status?"'$status'":'NULL';
    if(mysqli_query($conn,"INSERT INTO transactions(transaction_type,amount,transaction_date,description,company_id,category_id,payment_method,status) VALUES('$type',$amount,'$date','$desc',$cid,$catid,$payval,$stval)")){
      header("Location: transactions.php?msg=added"); exit;
    } else $error="DB Error: ".mysqli_error($conn);
  } else $error="Type, amount and date are required.";
}
?>
<div class="topbar"><div class="topbar-left"><h4>Add Transaction</h4><p>Record a new income or expense</p></div><div class="topbar-right"><a href="transactions.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a></div></div>
<div class="page-content fade-in"><div class="section-card" style="max-width:680px">
  <div class="section-header"><div class="section-title"><i class="bi bi-receipt"></i> Transaction Details</div></div>
  <div class="section-body">
    <?php if($error):?><div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> <?=htmlspecialchars($error)?></div><?php endif;?>
    <form method="post">
      <div class="form-row">
        <div class="form-group"><label class="form-label">Type *</label>
          <select name="transaction_type" class="form-control" required><option value="">— Select —</option>
            <option value="income" <?=(($_POST['transaction_type']??'')==='income')?'selected':''?>>Income</option>
            <option value="expense" <?=(($_POST['transaction_type']??'')==='expense')?'selected':''?>>Expense</option>
          </select></div>
        <div class="form-group"><label class="form-label">Amount (₹) *</label><input type="number" name="amount" class="form-control" placeholder="0.00" step="0.01" min="0.01" required value="<?=htmlspecialchars($_POST['amount']??'')?>"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Date *</label><input type="date" name="transaction_date" class="form-control" required value="<?=htmlspecialchars($_POST['transaction_date']??date('Y-m-d'))?>"></div>
        <div class="form-group"><label class="form-label">Company</label>
          <select name="company_id" class="form-control"><option value="">— None —</option>
            <?php mysqli_data_seek($companies,0); while($c=mysqli_fetch_assoc($companies)):?><option value="<?=$c['company_id']?>" <?=(($_POST['company_id']??'')==$c['company_id'])?'selected':''?>><?=htmlspecialchars($c['name'])?></option><?php endwhile;?>
          </select></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Category</label>
          <select name="category_id" class="form-control"><option value="">— None —</option>
            <?php while($cat=mysqli_fetch_assoc($categories)):?><option value="<?=$cat['cat_id']?>"><?=htmlspecialchars($cat['cat_name'])?> (<?=$cat['cat_type']?>)</option><?php endwhile;?>
          </select></div>
        <div class="form-group"><label class="form-label">Payment Method</label>
          <select name="payment_method" class="form-control"><option value="">— None —</option>
            <?php foreach(['cash','bank','upi','card'] as $pm):?><option value="<?=$pm?>" <?=(($_POST['payment_method']??'')===$pm)?'selected':''?>><?=ucfirst($pm)?></option><?php endforeach;?>
          </select></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Status</label>
          <select name="status" class="form-control"><option value="">— None —</option>
            <?php foreach(['pending','completed','failed'] as $st):?><option value="<?=$st?>" <?=(($_POST['status']??'')===$st)?'selected':''?>><?=ucfirst($st)?></option><?php endforeach;?>
          </select></div>
        <div class="form-group"><label class="form-label">Description</label><input type="text" name="description" class="form-control" placeholder="Brief note (optional)" value="<?=htmlspecialchars($_POST['description']??'')?>"></div>
      </div>
      <div style="display:flex;gap:10px;margin-top:6px"><button type="submit" name="save" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Transaction</button><a href="transactions.php" class="btn btn-secondary">Cancel</a></div>
    </form>
  </div>
</div></div>
<?php include("includes/footer.php"); ?>
