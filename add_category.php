<?php
include("includes/auth_check.php"); include("includes/db.php");
include("includes/header.php"); include("includes/sidebar.php");
$companies=mysqli_query($conn,"SELECT company_id,name FROM company WHERE status='active' ORDER BY name");
$error="";
if(isset($_POST['save'])){
  $f=function($v) use($conn){ return mysqli_real_escape_string($conn,trim($v)); };
  $name=$f($_POST['cat_name']); $type=$f($_POST['cat_type']); $desc=$f($_POST['description']);
  $cid=intval($_POST['company_id']); $active=isset($_POST['is_active'])?1:0;
  if($name && $type){
    $cval=$cid?$cid:'NULL';
    if(mysqli_query($conn,"INSERT INTO category(cat_name,cat_type,description,company_id,is_active,status) VALUES('$name','$type','$desc',$cval,$active,'active')")){
      header("Location: category.php?msg=added"); exit;
    } else $error="DB Error: ".mysqli_error($conn);
  } else $error="Name and type required.";
}
?>
<div class="topbar"><div class="topbar-left"><h4>Add Category</h4><p>Create a new transaction category</p></div><div class="topbar-right"><a href="category.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a></div></div>
<div class="page-content fade-in"><div class="section-card" style="max-width:560px">
  <div class="section-header"><div class="section-title"><i class="bi bi-tags"></i> Category Details</div></div>
  <div class="section-body">
    <?php if($error):?><div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> <?=htmlspecialchars($error)?></div><?php endif;?>
    <form method="post">
      <div class="form-row">
        <div class="form-group"><label class="form-label">Category Name *</label><input type="text" name="cat_name" class="form-control" required placeholder="e.g. Office Expense" value="<?=htmlspecialchars($_POST['cat_name']??'')?>"></div>
        <div class="form-group"><label class="form-label">Type *</label><select name="cat_type" class="form-control" required><option value="">— Select —</option><option value="income">Income</option><option value="expense">Expense</option></select></div>
      </div>
      <div class="form-group"><label class="form-label">Company</label>
        <select name="company_id" class="form-control"><option value="">— None —</option>
          <?php while($c=mysqli_fetch_assoc($companies)):?><option value="<?=$c['company_id']?>"><?=htmlspecialchars($c['name'])?></option><?php endwhile;?>
        </select></div>
      <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3" placeholder="Optional description..."><?=htmlspecialchars($_POST['description']??'')?></textarea></div>
      <div class="form-group"><label style="display:flex;align-items:center;gap:8px;cursor:pointer"><input type="checkbox" name="is_active" value="1" <?=!isset($_POST['save'])||isset($_POST['is_active'])?'checked':''?>> <span class="form-label" style="margin:0">Active</span></label></div>
      <div style="display:flex;gap:10px;margin-top:6px"><button type="submit" name="save" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Category</button><a href="category.php" class="btn btn-secondary">Cancel</a></div>
    </form>
  </div>
</div></div>
<?php include("includes/footer.php"); ?>
