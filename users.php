<?php
include("includes/auth_check.php"); include("includes/db.php");
if(isset($_GET['delete'])){ mysqli_query($conn,"DELETE FROM users WHERE user_id=".intval($_GET['delete'])); header("Location: users.php?msg=deleted"); exit; }
include("includes/header.php"); include("includes/sidebar.php");
$res=mysqli_query($conn,"SELECT u.*,c.name AS cname FROM users u LEFT JOIN company c ON u.company_id=c.company_id ORDER BY u.user_id DESC");
?>
<div class="topbar">
  <div class="topbar-left"><h4>Users</h4><p>Manage system users</p></div>
  <div class="topbar-right"><a href="add_user.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Add User</a></div>
</div>
<div class="page-content fade-in">
  <?php if(isset($_GET['msg'])):?>
    <?php if($_GET['msg']==='added'):?><div class="alert-success"><i class="bi bi-check-circle-fill"></i> User added!</div><?php endif;?>
    <?php if($_GET['msg']==='updated'):?><div class="alert-success"><i class="bi bi-check-circle-fill"></i> User updated!</div><?php endif;?>
    <?php if($_GET['msg']==='deleted'):?><div class="alert-info"><i class="bi bi-info-circle-fill"></i> User deleted.</div><?php endif;?>
  <?php endif;?>
  <div class="section-card">
    <div class="section-header"><div class="section-title"><i class="bi bi-people"></i> All Users</div><span class="badge badge-accent"><?=mysqli_num_rows($res)?> Users</span></div>
    <table class="data-table"><thead><tr><th>ID</th><th>Name / Email</th><th>Role</th><th>Company</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if(mysqli_num_rows($res)===0):?><tr><td colspan="6"><div class="empty-state"><i class="bi bi-people"></i><p>No users found.</p></div></td></tr>
    <?php else: while($r=mysqli_fetch_assoc($res)):?>
    <tr>
      <td><span class="id-chip">#<?=$r['user_id']?></span></td>
      <td><div style="display:flex;align-items:center;gap:10px">
        <div class="user-avatar" style="width:30px;height:30px;font-size:11px;flex-shrink:0"><?=strtoupper(substr($r['email']??'U',0,1))?></div>
        <div><strong><?=htmlspecialchars($r['name']??'')?></strong><br><small style="color:var(--text-muted)"><?=htmlspecialchars($r['email']??'')?></small></div>
      </div></td>
      <td><?php $role=strtolower($r['role']??'user');?><span class="badge <?=$role==='admin'?'badge-accent':'badge-amber'?>"><i class="bi bi-<?=$role==='admin'?'shield-check':'person'?>"></i> <?=ucfirst($role)?></span></td>
      <td><?=htmlspecialchars($r['cname']??'—')?></td>
      <td><?php $s=strtolower($r['status']??'active');?><span class="badge <?=$s==='active'?'badge-green':'badge-red'?>"><?=ucfirst($s)?></span></td>
      <td><div class="action-btns">
        <a href="edit_user.php?id=<?=$r['user_id']?>" class="btn btn-secondary btn-xs"><i class="bi bi-pencil"></i></a>
        <a href="users.php?delete=<?=$r['user_id']?>" class="btn btn-danger btn-xs" onclick="return confirm('Delete this user?')"><i class="bi bi-trash"></i></a>
      </div></td>
    </tr>
    <?php endwhile; endif;?>
    </tbody></table>
  </div>
</div>
<?php include("includes/footer.php"); ?>
