<?php
include("includes/auth_check.php"); include("includes/db.php");
$id=intval($_GET['id']??0);
$row=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM company WHERE company_id=$id"));
if(!$row){header("Location: company.php");exit;}
$error="";
if(isset($_POST['save'])){
  $f=function($v) use($conn){ return mysqli_real_escape_string($conn,trim($v)); };
  $name=$f($_POST['name']); $type=$f($_POST['type']); $industry=$f($_POST['industry']);
  $reg=$f($_POST['registration_no']); $contact=$f($_POST['contact_person']);
  $email=$f($_POST['email']); $phone=$f($_POST['phone']);
  $city=$f($_POST['city']); $state=$f($_POST['state']); $website=$f($_POST['website']); $status=$f($_POST['status']);
  if($name && $type){
    if(mysqli_query($conn,"UPDATE company SET name='$name',type='$type',industry='$industry',registration_no='$reg',contact_person='$contact',email='$email',phone='$phone',city='$city',state='$state',website='$website',status='$status' WHERE company_id=$id")){
      header("Location: company.php?msg=updated"); exit;
    } else $error="DB Error: ".mysqli_error($conn);
  } else $error="Name and type required.";
  $row=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM company WHERE company_id=$id"));
}
include("includes/header.php"); include("includes/sidebar.php");
?>
<div class="topbar"><div class="topbar-left"><h4>Edit Company</h4><p>Update company details</p></div><div class="topbar-right"><a href="company.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a></div></div>
<div class="page-content fade-in"><div class="section-card" style="max-width:680px">
  <div class="section-header"><div class="section-title"><i class="bi bi-pencil-square"></i> Editing: <?=htmlspecialchars($row['name'])?></div></div>
  <div class="section-body">
    <?php if($error):?><div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> <?=htmlspecialchars($error)?></div><?php endif;?>
    <form method="post">
      <div class="form-row">
        <div class="form-group"><label class="form-label">Company Name *</label><input type="text" name="name" class="form-control" required value="<?=htmlspecialchars($row['name'])?>"></div>
        <div class="form-group"><label class="form-label">Type *</label><select name="type" class="form-control"><?php foreach(['Pvt Ltd','LLP','Sole Proprietor'] as $t):?><option value="<?=$t?>" <?=$row['type']===$t?'selected':''?>><?=$t?></option><?php endforeach;?></select></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Industry</label><input type="text" name="industry" class="form-control" value="<?=htmlspecialchars($row['industry']??'')?>"></div>
        <div class="form-group"><label class="form-label">Reg No</label><input type="text" name="registration_no" class="form-control" value="<?=htmlspecialchars($row['registration_no']??'')?>"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Contact Person</label><input type="text" name="contact_person" class="form-control" value="<?=htmlspecialchars($row['contact_person']??'')?>"></div>
        <div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?=htmlspecialchars($row['phone']??'')?>"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?=htmlspecialchars($row['email']??'')?>"></div>
        <div class="form-group"><label class="form-label">Website</label><input type="text" name="website" class="form-control" value="<?=htmlspecialchars($row['website']??'')?>"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">City</label><input type="text" name="city" class="form-control" value="<?=htmlspecialchars($row['city']??'')?>"></div>
        <div class="form-group"><label class="form-label">State</label><input type="text" name="state" class="form-control" value="<?=htmlspecialchars($row['state']??'')?>"></div>
      </div>
      <div class="form-group" style="max-width:200px"><label class="form-label">Status</label><select name="status" class="form-control"><option value="active" <?=$row['status']==='active'?'selected':''?>>Active</option><option value="inactive" <?=$row['status']==='inactive'?'selected':''?>>Inactive</option></select></div>
      <div style="display:flex;gap:10px;margin-top:6px"><button type="submit" name="save" class="btn btn-primary"><i class="bi bi-check-lg"></i> Update</button><a href="company.php" class="btn btn-secondary">Cancel</a></div>
    </form>
  </div>
</div></div>
<?php include("includes/footer.php"); ?>
