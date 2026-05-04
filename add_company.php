<?php
include("includes/auth_check.php"); include("includes/db.php");
include("includes/header.php"); include("includes/sidebar.php");
$error="";
if(isset($_POST['save'])){
  $f=function($v) use($conn){ return mysqli_real_escape_string($conn,trim($v)); };
  $name=$f($_POST['name']); $type=$f($_POST['type']); $industry=$f($_POST['industry']);
  $reg=$f($_POST['registration_no']); $contact=$f($_POST['contact_person']);
  $email=$f($_POST['email']); $phone=$f($_POST['phone']);
  $city=$f($_POST['city']); $state=$f($_POST['state']); $website=$f($_POST['website']);
  if($name && $type){
    if(mysqli_query($conn,"INSERT INTO company(name,type,industry,registration_no,contact_person,email,phone,city,state,website,status) VALUES('$name','$type','$industry','$reg','$contact','$email','$phone','$city','$state','$website','active')")){
      header("Location: company.php?msg=added"); exit;
    } else $error="DB Error: ".mysqli_error($conn);
  } else $error="Company name and type are required.";
}
?>
<div class="topbar"><div class="topbar-left"><h4>Add Company</h4><p>Register a new company</p></div><div class="topbar-right"><a href="company.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back</a></div></div>
<div class="page-content fade-in"><div class="section-card" style="max-width:680px">
  <div class="section-header"><div class="section-title"><i class="bi bi-buildings"></i> Company Details</div></div>
  <div class="section-body">
    <?php if($error):?><div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> <?=htmlspecialchars($error)?></div><?php endif;?>
    <form method="post">
      <div class="form-row">
        <div class="form-group"><label class="form-label">Company Name *</label><input type="text" name="name" class="form-control" required placeholder="e.g. TechNova Pvt Ltd" value="<?=htmlspecialchars($_POST['name']??'')?>"></div>
        <div class="form-group"><label class="form-label">Company Type *</label>
          <select name="type" class="form-control" required><option value="">— Select —</option>
            <?php foreach(['Pvt Ltd','LLP','Sole Proprietor'] as $t):?><option value="<?=$t?>" <?=(($_POST['type']??'')===$t)?'selected':''?>><?=$t?></option><?php endforeach;?>
          </select></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Industry</label><input type="text" name="industry" class="form-control" placeholder="e.g. Information Technology" value="<?=htmlspecialchars($_POST['industry']??'')?>"></div>
        <div class="form-group"><label class="form-label">Registration No</label><input type="text" name="registration_no" class="form-control" placeholder="e.g. TNX2026MH12345" value="<?=htmlspecialchars($_POST['registration_no']??'')?>"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Contact Person</label><input type="text" name="contact_person" class="form-control" placeholder="Full name" value="<?=htmlspecialchars($_POST['contact_person']??'')?>"></div>
        <div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" placeholder="+91 9876543210" value="<?=htmlspecialchars($_POST['phone']??'')?>"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control" placeholder="contact@company.com" value="<?=htmlspecialchars($_POST['email']??'')?>"></div>
        <div class="form-group"><label class="form-label">Website</label><input type="text" name="website" class="form-control" placeholder="https://company.com" value="<?=htmlspecialchars($_POST['website']??'')?>"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label class="form-label">City</label><input type="text" name="city" class="form-control" placeholder="e.g. Mumbai" value="<?=htmlspecialchars($_POST['city']??'')?>"></div>
        <div class="form-group"><label class="form-label">State</label><input type="text" name="state" class="form-control" placeholder="e.g. Maharashtra" value="<?=htmlspecialchars($_POST['state']??'')?>"></div>
      </div>
      <div style="display:flex;gap:10px;margin-top:6px"><button type="submit" name="save" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Company</button><a href="company.php" class="btn btn-secondary">Cancel</a></div>
    </form>
  </div>
</div></div>
<?php include("includes/footer.php"); ?>
