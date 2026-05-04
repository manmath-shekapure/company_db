<?php
include("includes/auth_check.php"); include("includes/db.php");
$msg="";
if(isset($_POST['save'])){
  foreach($_POST['settings'] as $key=>$val){
    $k=mysqli_real_escape_string($conn,$key);
    $v=mysqli_real_escape_string($conn,trim($val));
    $cid=intval($_POST['company_id']);
    mysqli_query($conn,"UPDATE common_setting SET setting_value='$v' WHERE setting_key='$k' AND company_id=$cid");
  }
  $msg="Settings updated successfully!";
}
$companies=mysqli_query($conn,"SELECT company_id,name FROM company WHERE status='active' ORDER BY name");
$sel_company=intval($_GET['company_id']??1);
$settings=mysqli_query($conn,"SELECT * FROM common_setting WHERE company_id=$sel_company ORDER BY setting_id");
include("includes/header.php"); include("includes/sidebar.php");
?>
<div class="topbar"><div class="topbar-left"><h4>Settings</h4><p>Manage company-level settings</p></div></div>
<div class="page-content fade-in">
  <?php if($msg):?><div class="alert-success"><i class="bi bi-check-circle-fill"></i> <?=htmlspecialchars($msg)?></div><?php endif;?>

  <!-- Company filter -->
  <div class="section-card" style="max-width:400px;margin-bottom:20px">
    <div class="section-body" style="padding:14px 20px">
      <form method="get" style="display:flex;align-items:center;gap:12px">
        <label class="form-label" style="margin:0;white-space:nowrap">Select Company:</label>
        <select name="company_id" class="form-control" onchange="this.form.submit()">
          <?php mysqli_data_seek($companies,0); while($c=mysqli_fetch_assoc($companies)):?>
            <option value="<?=$c['company_id']?>" <?=$sel_company==$c['company_id']?'selected':''?>><?=htmlspecialchars($c['name'])?></option>
          <?php endwhile;?>
        </select>
      </form>
    </div>
  </div>

  <div class="section-card" style="max-width:700px">
    <div class="section-header"><div class="section-title"><i class="bi bi-gear"></i> Company Settings</div></div>
    <?php if(mysqli_num_rows($settings)===0):?>
      <div class="empty-state"><i class="bi bi-gear"></i><p>No settings found for this company.</p></div>
    <?php else:?>
    <form method="post">
      <input type="hidden" name="company_id" value="<?=$sel_company?>">
      <?php while($s=mysqli_fetch_assoc($settings)):?>
      <div class="setting-row">
        <div>
          <div class="setting-key"><?=htmlspecialchars(ucwords(str_replace('_',' ',$s['setting_key'])))?></div>
          <div class="setting-desc">Key: <code style="color:var(--accent);font-size:11px"><?=htmlspecialchars($s['setting_key'])?></code></div>
        </div>
        <div style="min-width:220px">
          <input type="text" name="settings[<?=htmlspecialchars($s['setting_key'])?>]" class="form-control" value="<?=htmlspecialchars($s['setting_value']??'')?>">
        </div>
      </div>
      <?php endwhile;?>
      <div style="padding:16px 22px"><button type="submit" name="save" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save Settings</button></div>
    </form>
    <?php endif;?>
  </div>
</div>
<?php include("includes/footer.php"); ?>
