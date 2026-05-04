<?php
/**
 * LOGIN DEBUGGER & PASSWORD RESET TOOL
 * DELETE THIS FILE after fixing your login!
 * Access: http://localhost/company_project_fixed/debug_login.php
 */
include("includes/db.php");

$msg = "";

// Reset password action
if (isset($_POST['reset'])) {
    $email    = trim($_POST['reset_email']);
    $newpass  = trim($_POST['new_password']);
    $escaped  = mysqli_real_escape_string($conn, $newpass);
    $e_email  = mysqli_real_escape_string($conn, $email);
    $q = "UPDATE users SET password='$escaped' WHERE email='$e_email'";
    if (mysqli_query($conn) && mysqli_affected_rows($conn) > 0) {
        $msg = "✅ Password updated! You can now login with: $email / $newpass";
    } else {
        // Try insert if not exists
        $qi = "INSERT INTO users (name, email, password, role) VALUES ('Admin','$e_email','$escaped','admin')";
        if (mysqli_query($conn, $qi)) {
            $msg = "✅ Admin user created! Login with: $email / $newpass";
        } else {
            $msg = "❌ Error: " . mysqli_error($conn);
        }
    }
}

// Fetch all users
$users = [];
$res = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
$tableExists = mysqli_num_rows($res) > 0;

if ($tableExists) {
    $res2 = mysqli_query($conn, "SELECT * FROM users LIMIT 20");
    while ($row = mysqli_fetch_assoc($res2)) {
        $users[] = $row;
    }
    // Get columns
    $cols = [];
    $res3 = mysqli_query($conn, "DESCRIBE users");
    while ($c = mysqli_fetch_assoc($res3)) $cols[] = $c['Field'];
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Login Debugger</title>
<style>
body{font-family:monospace;background:#0d0f14;color:#e8ecf4;padding:30px;max-width:900px;margin:0 auto}
h2{color:#6c63ff;margin-bottom:6px}
.warn{background:rgba(255,184,48,.15);border:1px solid rgba(255,184,48,.4);color:#ffb830;padding:12px 16px;border-radius:8px;margin-bottom:20px;font-size:13px}
.ok{background:rgba(0,214,143,.12);border:1px solid rgba(0,214,143,.3);color:#00d68f;padding:12px 16px;border-radius:8px;margin-bottom:20px}
.err{background:rgba(255,77,109,.12);border:1px solid rgba(255,77,109,.3);color:#ff4d6d;padding:12px 16px;border-radius:8px;margin-bottom:20px}
table{width:100%;border-collapse:collapse;margin-bottom:24px;font-size:12px}
th{background:#1a1e2b;padding:8px 12px;text-align:left;color:#6c63ff;border-bottom:1px solid #252a3a}
td{padding:8px 12px;border-bottom:1px solid #1a1e2b;word-break:break-all}
input{background:#1a1e2b;border:1px solid #252a3a;color:#e8ecf4;padding:8px 12px;border-radius:6px;font-family:monospace;width:100%;margin-bottom:10px}
button{background:#6c63ff;color:#fff;border:none;padding:10px 20px;border-radius:6px;cursor:pointer;font-weight:bold}
label{font-size:12px;color:#8a93b0;display:block;margin-bottom:4px}
.section{background:#13161e;border:1px solid #252a3a;border-radius:10px;padding:20px;margin-bottom:20px}
</style>
</head>
<body>

<h2>🔍 Login Debugger</h2>
<div class="warn">⚠️ DELETE this file (debug_login.php) after fixing your login!</div>

<?php if ($msg): ?>
<div class="<?= str_starts_with($msg,'✅') ? 'ok' : 'err' ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="section">
<h3 style="margin-bottom:12px;color:#e8ecf4">DB Connection</h3>
<?php if ($conn): ?>
<div class="ok">✅ Connected to MySQL successfully</div>
<?php else: ?>
<div class="err">❌ Cannot connect: <?= mysqli_connect_error() ?></div>
<?php endif; ?>

<p><strong>Table 'users' exists:</strong> <?= $tableExists ? '✅ Yes' : '❌ No — run setup.sql first' ?></p>
</div>

<?php if ($tableExists && count($users) > 0): ?>
<div class="section">
<h3 style="margin-bottom:12px;color:#e8ecf4">Users in Database</h3>
<table>
<tr><?php foreach($cols as $c) echo "<th>$c</th>"; ?></tr>
<?php foreach($users as $u): ?>
<tr><?php foreach($cols as $c) echo "<td>".htmlspecialchars($u[$c] ?? '')."</td>"; ?></tr>
<?php endforeach; ?>
</table>
<p style="color:#8a93b0;font-size:12px">💡 The "password" column shows what's stored. If it looks like a long hash (starts with $2y$), it's bcrypt. If it's 32 chars, it's MD5. Otherwise plain text. The login page handles all three automatically.</p>
</div>
<?php elseif($tableExists): ?>
<div class="err">❌ No users in the database. Use the reset form below to create one.</div>
<?php endif; ?>

<div class="section">
<h3 style="margin-bottom:14px;color:#e8ecf4">Reset / Create Admin Password</h3>
<form method="post">
    <label>Email address</label>
    <input type="email" name="reset_email" value="admin@company.com" required>
    <label>New password (plain text)</label>
    <input type="text" name="new_password" value="admin123" required>
    <button type="submit" name="reset">Set Password & Save</button>
</form>
</div>

<p style="color:#4e5670;font-size:11px">After fixing login → delete this file for security.</p>
</body>
</html>
