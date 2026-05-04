<?php
include("includes/auth_check.php"); include("includes/db.php");
$id=intval($_GET['id']??0);
$row=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE user_id=$id"));
if(!$row){header("Location: users.php");exit;}
$error="";
if(isset($_POST['save'])){
  $f=function($v) use($conn){ return mysqli_real_escape_string($conn,trim($v)); };
  $name=$f($_POST['name']); $email=$f($_POST['email']); $pass=$f($_POST['password']); $role=$f($_POST['role']); $cid=intval($_POST['company_id']); $status=$f($_POST['status']);
  if($name && $email){
    $cval=$cid?$cid:'NULL';
    $passql=$pass?"password='$pass',":'';
    if(mysqli_query($conn,"UPDATE users SET name='$name',email='$email',{$passql}role='$role',company_id=$cval,status='$status' WHERE user_id=$id")){
      header("Location: users.php?msg=updated"); exit;
    } else $error="DB Error: ".mysqli_error($conn);
  } else $error="Name and email required.";
  $row=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE user_id=$id"));
}
$companies=mysqli_query($conn,"SELECT company_id,name FROM company WHERE status='active' ORDER BY name");
include("includes/header.php"); include("includes/sidebar.php");
?>
<div class="topbar"><div class="topbar-left"><h4>Edit User</h4><p>Update user details</p></div><div class="topbar-right"><a href="users.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a></div></div>
<div class="page-content fade-in"><div class="section-card" style="max-width:560px">
  <div class="section-header"><div class="section-title"><i class="bi bi-pencil-square"></i> Editing: <?=htmlspecialchars($row['name']??$row['email'])?></div></div>
  <div class="section-body">
    <?php if($error):?><div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> <?=htmlspecialchars($error)?></div><?php endif;?>
    <form method="post">
      <div class="form-group"><label class="form-label">Full Name *</label><input type="text" name="name" class="form-control" required value="<?=htmlspecialchars($row['name']??'')?>"></div>
      <div class="form-group"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" required value="<?=htmlspecialchars($row['email']??'')?>"></div>
      <div class="form-group"><label class="form-label">Password <small style="color:var(--text-muted)">(leave blank = no change)</small></label><input type="text" name="password" class="form-control" placeholder="New password"></div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Role</label><select name="role" class="form-control"><option value="user" <?=$row['role']==='user'?'selected':''?>>User</option><option value="admin" <?=$row['role']==='admin'?'selected':''?>>Admin</option></select></div>
        <div class="form-group"><label class="form-label">Status</label><select name="status" class="form-control"><option value="active" <?=$row['status']==='active'?'selected':''?>>Active</option><option value="inactive" <?=$row['status']==='inactive'?'selected':''?>>Inactive</option></select></div>
      </div>
      <div class="form-group"><label class="form-label">Company</label>
        <select name="company_id" class="form-control"><option value="">— None —</option>
          <?php while($c=mysqli_fetch_assoc($companies)):?><option value="<?=$c['company_id']?>" <?=$row['company_id']==$c['company_id']?'selected':''?>><?=htmlspecialchars($c['name'])?></option><?php endwhile;?>
        </select></div>
      <div style="display:flex;gap:10px;margin-top:6px"><button type="submit" name="save" class="btn btn-primary"><i class="bi bi-check-lg"></i> Update User</button><a href="users.php" class="btn btn-secondary">Cancel</a></div>
    </form>
  </div>
</div></div>
<?php include("includes/footer.php"); ?>
