<?php
include("includes/auth_check.php"); include("includes/db.php");
if(isset($_GET['delete'])){ mysqli_query($conn,"DELETE FROM category WHERE cat_id=".intval($_GET['delete'])); header("Location: category.php?msg=deleted"); exit; }
include("includes/header.php"); include("includes/sidebar.php");
$res=mysqli_query($conn,"SELECT cat.*,c.name AS cname FROM category cat LEFT JOIN company c ON cat.company_id=c.company_id ORDER BY cat.cat_id DESC");
?>
<div class="topbar">
  <div class="topbar-left"><h4>Categories</h4><p>Manage income & expense categories</p></div>
  <div class="topbar-right"><a href="add_category.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Add Category</a></div>
</div>
<div class="page-content fade-in">
  <?php if(isset($_GET['msg'])):?>
    <?php if($_GET['msg']==='added'):?><div class="alert-success"><i class="bi bi-check-circle-fill"></i> Category added!</div><?php endif;?>
    <?php if($_GET['msg']==='updated'):?><div class="alert-success"><i class="bi bi-check-circle-fill"></i> Category updated!</div><?php endif;?>
    <?php if($_GET['msg']==='deleted'):?><div class="alert-info"><i class="bi bi-info-circle-fill"></i> Category deleted.</div><?php endif;?>
  <?php endif;?>
  <div class="section-card">
    <div class="section-header"><div class="section-title"><i class="bi bi-tags"></i> All Categories</div><span class="badge badge-accent"><?=mysqli_num_rows($res)?> Total</span></div>
    <table class="data-table"><thead><tr><th>ID</th><th>Category Name</th><th>Type</th><th>Company</th><th>Description</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if(mysqli_num_rows($res)===0):?><tr><td colspan="7"><div class="empty-state"><i class="bi bi-tags"></i><p>No categories yet. <a href="add_category.php" style="color:var(--accent)">Add one</a></p></div></td></tr>
    <?php else: while($r=mysqli_fetch_assoc($res)):?>
    <tr>
      <td><span class="id-chip">#<?=$r['cat_id']?></span></td>
      <td><strong><?=htmlspecialchars($r['cat_name'])?></strong></td>
      <td><?php $t=strtolower($r['cat_type']??'');?><span class="badge <?=$t==='income'?'badge-green':'badge-red'?>"><i class="bi bi-<?=$t==='income'?'arrow-up':'arrow-down'?>"></i> <?=ucfirst($t)?></span></td>
      <td><?=htmlspecialchars($r['cname']??'—')?></td>
      <td style="max-width:200px;color:var(--text-muted)"><?=htmlspecialchars($r['description']??'—')?></td>
      <td><?php $s=$r['is_active']?'active':'inactive';?><span class="badge <?=$r['is_active']?'badge-green':'badge-red'?>"><?=ucfirst($s)?></span></td>
      <td><div class="action-btns">
        <a href="edit_category.php?id=<?=$r['cat_id']?>" class="btn btn-secondary btn-xs"><i class="bi bi-pencil"></i></a>
        <a href="category.php?delete=<?=$r['cat_id']?>" class="btn btn-danger btn-xs" onclick="return confirm('Delete this category?')"><i class="bi bi-trash"></i></a>
      </div></td>
    </tr>
    <?php endwhile; endif;?>
    </tbody></table>
  </div>
</div>
<?php include("includes/footer.php"); ?>
