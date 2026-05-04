<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    // Determine correct path depth for redirect
    $depth = substr_count($_SERVER['PHP_SELF'], '/') - 2;
    $base  = str_repeat('../', $depth);
    header("Location: " . $base . "auth/login.php");
    exit();
}
?>
