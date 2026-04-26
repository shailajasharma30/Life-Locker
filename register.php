<?php
// register.php — redirects to login.php with register tab pre-selected
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
header('Location: login.php#register');
exit;
?>
