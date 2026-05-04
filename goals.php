<?php
include("includes/auth_check.php"); include("includes/db.php");
if(isset($_GET['delete'])){ mysqli_query($conn,"DELETE FROM goals WHERE goal_id=".intval($_GET['delete'])); header("Location: goals.php?msg=deleted"); exit; }
include("includes/header.php"); include("includes/sidebar.php");
$res=mysqli_query($conn,"SELECT g.*,c.name AS cname FROM goals g LEFT JOIN company c ON g.company_id=c.company_id ORDER BY g.goal_id DESC");
?>
<div class="topbar">
  <div class="topbar-left"><h4>Goals</h4><p>Track business goals and targets</p></div>
  <div class="topbar-right"><a href="add_goal.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Add Goal</a></div>
</div>
<div class="page-content fade-in">
  <?php if(isset($_GET['msg'])):?>
    <?php if($_GET['msg']==='added'):?><div class="alert-success"><i class="bi bi-check-circle-fill"></i> Goal added!</div><?php endif;?>
    <?php if($_GET['msg']==='updated'):?><div class="alert-success"><i class="bi bi-check-circle-fill"></i> Goal updated!</div><?php endif;?>
    <?php if($_GET['msg']==='deleted'):?><div class="alert-info"><i class="bi bi-info-circle-fill"></i> Goal deleted.</div><?php endif;?>
  <?php endif;?>
  <div class="section-card">
    <div class="section-header"><div class="section-title"><i class="bi bi-trophy"></i> All Goals</div><span class="badge badge-accent"><?=mysqli_num_rows($res)?> Goals</span></div>
    <table class="data-table"><thead><tr><th>ID</th><th>Goal Name</th><th>Type</th><th>Company</th><th>Target</th><th>Achieved</th><th>Progress</th><th>Period</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if(mysqli_num_rows($res)===0):?><tr><td colspan="10"><div class="empty-state"><i class="bi bi-trophy"></i><p>No goals yet. <a href="add_goal.php" style="color:var(--accent)">Add one</a></p></div></td></tr>
    <?php else: while($r=mysqli_fetch_assoc($res)):
      $pct=$r['target_value']>0?min(100,round(($r['achieved_value']/$r['target_value'])*100)):0;
      $barclass=$pct>=100?'green':($pct>=50?'':'red');
    ?>
    <tr>
      <td><span class="id-chip">#<?=$r['goal_id']?></span></td>
      <td><strong><?=htmlspecialchars($r['goal_name'])?></strong></td>
      <td><span class="badge badge-blue"><?=ucfirst($r['goal_type']??'—')?></span></td>
      <td><?=htmlspecialchars($r['cname']??'—')?></td>
      <td>₹ <?=number_format($r['target_value'],2)?></td>
      <td>₹ <?=number_format($r['achieved_value'],2)?></td>
      <td style="min-width:120px"><div style="font-size:11px;margin-bottom:4px;color:var(--text-muted)"><?=$pct?>%</div><div class="progress-wrap"><div class="progress-bar <?=$barclass?>" style="width:<?=$pct?>%"></div></div></td>
      <td style="font-size:12px"><?=htmlspecialchars($r['start_date']??'')?><br><?=htmlspecialchars($r['end_date']??'')?></td>
      <td><?php $s=$r['status']??'active'; $cls=['active'=>'badge-accent','completed'=>'badge-green','failed'=>'badge-red'];?><span class="badge <?=$cls[$s]??'badge-amber'?>"><?=ucfirst($s)?></span></td>
      <td><div class="action-btns">
        <a href="edit_goal.php?id=<?=$r['goal_id']?>" class="btn btn-secondary btn-xs"><i class="bi bi-pencil"></i></a>
        <a href="goals.php?delete=<?=$r['goal_id']?>" class="btn btn-danger btn-xs" onclick="return confirm('Delete this goal?')"><i class="bi bi-trash"></i></a>
      </div></td>
    </tr>
    <?php endwhile; endif;?>
    </tbody></table>
  </div>
</div>
<?php include("includes/footer.php"); ?>
