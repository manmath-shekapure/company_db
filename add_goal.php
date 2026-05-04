<?php
include("includes/auth_check.php"); include("includes/db.php");
include("includes/header.php"); include("includes/sidebar.php");
$companies=mysqli_query($conn,"SELECT company_id,name FROM company WHERE status='active' ORDER BY name");
$error="";
if(isset($_POST['save'])){
  $f=function($v) use($conn){ return mysqli_real_escape_string($conn,trim($v)); };
  $name=$f($_POST['goal_name']); $type=$f($_POST['goal_type']); $target=floatval($_POST['target_value']);
  $achieved=floatval($_POST['achieved_value']); $start=$f($_POST['start_date']); $end=$f($_POST['end_date']);
  $status=$f($_POST['status']); $cid=intval($_POST['company_id']);
  if($name && $target>0 && $start && $end){
    $cval=$cid?$cid:'NULL';
    if(mysqli_query($conn,"INSERT INTO goals(goal_name,goal_type,target_value,achieved_value,start_date,end_date,status,company_id) VALUES('$name','$type',$target,$achieved,'$start','$end','$status',$cval)")){
      header("Location: goals.php?msg=added"); exit;
    } else $error="DB Error: ".mysqli_error($conn);
  } else $error="Name, target, start and end date required.";
}
?>
<div class="topbar"><div class="topbar-left"><h4>Add Goal</h4><p>Set a new business goal</p></div><div class="topbar-right"><a href="goals.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a></div></div>
<div class="page-content fade-in"><div class="section-card" style="max-width:620px">
  <div class="section-header"><div class="section-title"><i class="bi bi-trophy"></i> Goal Details</div></div>
  <div class="section-body">
    <?php if($error):?><div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> <?=htmlspecialchars($error)?></div><?php endif;?>
    <form method="post">
      <div class="form-row">
        <div class="form-group"><label class="form-label">Goal Name *</label><input type="text" name="goal_name" class="form-control" required placeholder="e.g. Q1 Revenue Target" value="<?=htmlspecialchars($_POST['goal_name']??'')?>"></div>
        <div class="form-group"><label class="form-label">Goal Type</label>
          <select name="goal_type" class="form-control"><option value="">— Select —</option>
            <?php foreach(['sales','revenue','leads'] as $t):?><option value="<?=$t?>" <?=(($_POST['goal_type']??'')===$t)?'selected':''?>><?=ucfirst($t)?></option><?php endforeach;?>
          </select></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Target Value (₹) *</label><input type="number" name="target_value" step="0.01" class="form-control" required placeholder="0.00" value="<?=htmlspecialchars($_POST['target_value']??'')?>"></div>
        <div class="form-group"><label class="form-label">Achieved Value (₹)</label><input type="number" name="achieved_value" step="0.01" class="form-control" placeholder="0.00" value="<?=htmlspecialchars($_POST['achieved_value']??'0')?>"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Start Date *</label><input type="date" name="start_date" class="form-control" required value="<?=htmlspecialchars($_POST['start_date']??date('Y-m-d'))?>"></div>
        <div class="form-group"><label class="form-label">End Date *</label><input type="date" name="end_date" class="form-control" required value="<?=htmlspecialchars($_POST['end_date']??'')?>"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Company</label>
          <select name="company_id" class="form-control"><option value="">— None —</option>
            <?php while($c=mysqli_fetch_assoc($companies)):?><option value="<?=$c['company_id']?>"><?=htmlspecialchars($c['name'])?></option><?php endwhile;?>
          </select></div>
        <div class="form-group"><label class="form-label">Status</label>
          <select name="status" class="form-control"><?php foreach(['active','completed','failed'] as $s):?><option value="<?=$s?>"><?=ucfirst($s)?></option><?php endforeach;?></select></div>
      </div>
      <div style="display:flex;gap:10px;margin-top:6px"><button type="submit" name="save" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Goal</button><a href="goals.php" class="btn btn-secondary">Cancel</a></div>
    </form>
  </div>
</div></div>
<?php include("includes/footer.php"); ?>
