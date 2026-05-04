<?php
include("includes/auth_check.php"); include("includes/db.php");
include("includes/header.php"); include("includes/sidebar.php");
$companies=mysqli_query($conn,"SELECT company_id,name FROM company WHERE status='active' ORDER BY name");
$error="";
if(isset($_POST['save'])){
  $f=function($v) use($conn){ return mysqli_real_escape_string($conn,trim($v)); };
  $name=$f($_POST['name']); $email=$f($_POST['email']); $pass=$f($_POST['password']); $role=$f($_POST['role']); $cid=intval($_POST['company_id']); $status=$f($_POST['status']);
  if($name && $email && $pass){
    $cval=$cid?$cid:'NULL';
    if(mysqli_query($conn,"INSERT INTO users(name,email,password,role,company_id,status) VALUES('$name','$email','$pass','$role',$cval,'$status')")){
      header("Location: users.php?msg=added"); exit;
    } else $error="DB Error: ".mysqli_error($conn);
  } else $error="Name, email and password are required.";
}
?>
<div class="topbar"><div class="topbar-left"><h4>Add User</h4><p>Create a new system user</p></div><div class="topbar-right"><a href="users.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a></div></div>
<div class="page-content fade-in"><div class="section-card" style="max-width:560px">
  <div class="section-header"><div class="section-title"><i class="bi bi-person-plus"></i> User Details</div></div>
  <div class="section-body">
    <?php if($error):?><div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> <?=htmlspecialchars($error)?></div><?php endif;?>
    <form method="post">
      <div class="form-group"><label class="form-label">Full Name *</label><input type="text" name="name" class="form-control" required placeholder="e.g. Manoj Patil" value="<?=htmlspecialchars($_POST['name']??'')?>"></div>
      <div class="form-group"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" required placeholder="user@company.com" value="<?=htmlspecialchars($_POST['email']??'')?>"></div>
      <div class="form-group"><label class="form-label">Password *</label><input type="text" name="password" class="form-control" required placeholder="Set a password" value="<?=htmlspecialchars($_POST['password']??'')?>"></div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Role</label><select name="role" class="form-control"><option value="user">User</option><option value="admin">Admin</option></select></div>
        <div class="form-group"><label class="form-label">Status</label><select name="status" class="form-control"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
      </div>
      <div class="form-group"><label class="form-label">Company</label>
        <select name="company_id" class="form-control"><option value="">— None —</option>
          <?php while($c=mysqli_fetch_assoc($companies)):?><option value="<?=$c['company_id']?>"><?=htmlspecialchars($c['name'])?></option><?php endwhile;?>
        </select></div>
      <div style="display:flex;gap:10px;margin-top:6px"><button type="submit" name="save" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save User</button><a href="users.php" class="btn btn-secondary">Cancel</a></div>
    </form>
  </div>
</div></div>
<?php include("includes/footer.php"); ?>
