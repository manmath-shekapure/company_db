<?php
if(session_status()===PHP_SESSION_NONE) session_start();
if(isset($_SESSION['user_id'])){ header("Location: ../dashboard.php"); exit; }
include("../includes/db.php");
$error="";
if(isset($_POST['login'])){
  $email=trim($_POST['email']); $password=trim($_POST['password']);
  $q="SELECT * FROM users WHERE email='".mysqli_real_escape_string($conn,$email)."' LIMIT 1";
  $res=mysqli_query($conn,$q);
  if($res && mysqli_num_rows($res)>0){
    $user=mysqli_fetch_assoc($res); $stored=$user['password']; $matched=false;
    if($password===$stored) $matched=true;
    elseif(md5($password)===$stored) $matched=true;
    elseif(function_exists('password_verify')&&password_verify($password,$stored)) $matched=true;
    if($matched){
      $_SESSION['user_id']=$user['user_id']; $_SESSION['name']=$user['name']??'';
      $_SESSION['email']=$user['email']; $_SESSION['company_id']=$user['company_id']??null; $_SESSION['role']=$user['role']??'user';
      header("Location: ../dashboard.php"); exit;
    } else $error="Incorrect password.";
  } else $error="No account found with that email.";
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Login — Company Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/style.css"></head><body>
<div class="login-wrap"><div class="login-card">
  <div class="login-logo"><i class="bi bi-building-fill"></i></div>
  <h2 class="login-title">Welcome Back</h2>
  <p class="login-sub">Sign in to your admin account</p>
  <?php if($error):?><div class="alert-error"><i class="bi bi-exclamation-circle-fill"></i> <?=htmlspecialchars($error)?></div><?php endif;?>
  <form method="post">
    <div class="form-group"><label class="form-label">Email Address</label><input type="email" name="email" class="form-control" placeholder="admin@company.com" value="<?=htmlspecialchars($_POST['email']??'')?>" required autofocus></div>
    <div class="form-group"><label class="form-label">Password</label><input type="password" name="password" class="form-control" placeholder="••••••••" required></div>
    <button type="submit" name="login" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px"><i class="bi bi-box-arrow-in-right"></i> Sign In</button>
  </form>
  <p style="text-align:center;margin-top:16px;font-size:11.5px;color:var(--text-muted)">Default: <code style="color:var(--accent)">admin@company.com</code> / <code style="color:var(--accent)">admin123</code></p>
</div></div></body></html>
