<?php
include("includes/auth_check.php"); include("includes/db.php");
$id=intval($_GET['id']??0);
$row=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM category WHERE cat_id=$id"));
if(!$row){header("Location: category.php");exit;}
$error="";
if(isset($_POST['save'])){
  $f=function($v) use($conn){ return mysqli_real_escape_string($conn,trim($v)); };
  $name=$f($_POST['cat_name']); $type=$f($_POST['cat_type']); $desc=$f($_POST['description']);
  $cid=intval($_POST['company_id']); $active=isset($_POST['is_active'])?1:0;
  if($name && $type){
    $cval=$cid?$cid:'NULL';
    if(mysqli_query($conn,"UPDATE category SET cat_name='$name',cat_type='$type',description='$desc',company_id=$cval,is_active=$active WHERE cat_id=$id")){
      header("Location: category.php?msg=updated"); exit;
    } else $error="DB Error: ".mysqli_error($conn);
  } else $error="Name and type required.";
  $row=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM category WHERE cat_id=$id"));
}
$companies=mysqli_query($conn,"SELECT company_id,name FROM company WHERE status='active' ORDER BY name");
include("includes/header.php"); include("includes/sidebar.php");
?>
<div class="topbar"><div class="topbar-left"><h4>Edit Category</h4><p>Update category details</p></div><div class="topbar-right"><a href="category.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a></div></div>
<div class="page-content fade-in"><div class="section-card" style="max-width:560px">
  <div class="section-header"><div class="section-title"><i class="bi bi-pencil-square"></i> Editing: <?=htmlspecialchars($row['cat_name'])?></div></div>
  <div class="section-body">
    <?php if($error):?><div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> <?=htmlspecialchars($error)?></div><?php endif;?>
    <form method="post">
      <div class="form-row">
        <div class="form-group"><label class="form-label">Category Name *</label><input type="text" name="cat_name" class="form-control" required value="<?=htmlspecialchars($row['cat_name'])?>"></div>
        <div class="form-group"><label class="form-label">Type *</label><select name="cat_type" class="form-control"><option value="income" <?=$row['cat_type']==='income'?'selected':''?>>Income</option><option value="expense" <?=$row['cat_type']==='expense'?'selected':''?>>Expense</option></select></div>
      </div>
      <div class="form-group"><label class="form-label">Company</label><select name="company_id" class="form-control"><option value="">— None —</option><?php while($c=mysqli_fetch_assoc($companies)):?><option value="<?=$c['company_id']?>" <?=$row['company_id']==$c['company_id']?'selected':''?>><?=htmlspecialchars($c['name'])?></option><?php endwhile;?></select></div>
      <div class="form-group"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"><?=htmlspecialchars($row['description']??'')?></textarea></div>
      <div class="form-group"><label style="display:flex;align-items:center;gap:8px;cursor:pointer"><input type="checkbox" name="is_active" value="1" <?=$row['is_active']?'checked':''?>> <span class="form-label" style="margin:0">Active</span></label></div>
      <div style="display:flex;gap:10px;margin-top:6px"><button type="submit" name="save" class="btn btn-primary"><i class="bi bi-check-lg"></i> Update</button><a href="category.php" class="btn btn-secondary">Cancel</a></div>
    </form>
  </div>
</div></div>
<?php include("includes/footer.php"); ?>
