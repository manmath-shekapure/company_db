<?php
include("includes/auth_check.php"); include("includes/db.php");
if(isset($_GET['delete'])){ mysqli_query($conn,"DELETE FROM company WHERE company_id=".intval($_GET['delete'])); header("Location: company.php?msg=deleted"); exit; }
include("includes/header.php"); include("includes/sidebar.php");
$res = mysqli_query($conn,"SELECT * FROM company ORDER BY company_id DESC");
?>
<div class="topbar">
  <div class="topbar-left"><h4>Companies</h4><p>Manage registered companies</p></div>
  <div class="topbar-right"><a href="add_company.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Add Company</a></div>
</div>
<div class="page-content fade-in">
  <?php if(isset($_GET['msg'])):?>
    <?php if($_GET['msg']==='added'):?><div class="alert-success"><i class="bi bi-check-circle-fill"></i> Company added!</div><?php endif;?>
    <?php if($_GET['msg']==='updated'):?><div class="alert-success"><i class="bi bi-check-circle-fill"></i> Company updated!</div><?php endif;?>
    <?php if($_GET['msg']==='deleted'):?><div class="alert-info"><i class="bi bi-info-circle-fill"></i> Company deleted.</div><?php endif;?>
  <?php endif;?>
  <div class="section-card">
    <div class="section-header"><div class="section-title"><i class="bi bi-buildings"></i> Company List</div><span class="badge badge-accent"><?=mysqli_num_rows($res)?> Total</span></div>
    <table class="data-table"><thead><tr><th>ID</th><th>Company Name</th><th>Type</th><th>Industry</th><th>City</th><th>Phone</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if(mysqli_num_rows($res)===0):?><tr><td colspan="8"><div class="empty-state"><i class="bi bi-buildings"></i><p>No companies yet. <a href="add_company.php" style="color:var(--accent)">Add one</a></p></div></td></tr>
    <?php else: while($r=mysqli_fetch_assoc($res)):?>
    <tr>
      <td><span class="id-chip">#<?=$r['company_id']?></span></td>
      <td><strong><?=htmlspecialchars($r['name'])?></strong><br><small style="color:var(--text-muted)"><?=htmlspecialchars($r['email']??'')?></small></td>
      <td><span class="badge badge-accent"><?=htmlspecialchars($r['type']??'—')?></span></td>
      <td><?=htmlspecialchars($r['industry']??'—')?></td>
      <td><?=htmlspecialchars($r['city']??'—')?></td>
      <td><?=htmlspecialchars($r['phone']??'—')?></td>
      <td><?php $s=strtolower($r['status']??'active');?><span class="badge <?=$s==='active'?'badge-green':'badge-amber'?>"><i class="bi bi-circle-fill" style="font-size:6px"></i> <?=ucfirst($s)?></span></td>
      <td><div class="action-btns">
        <a href="edit_company.php?id=<?=$r['company_id']?>" class="btn btn-secondary btn-xs"><i class="bi bi-pencil"></i> Edit</a>
        <a href="company.php?delete=<?=$r['company_id']?>" class="btn btn-danger btn-xs" onclick="return confirm('Delete this company?')"><i class="bi bi-trash"></i></a>
      </div></td>
    </tr>
    <?php endwhile; endif;?>
    </tbody></table>
  </div>
</div>
<?php include("includes/footer.php"); ?>
