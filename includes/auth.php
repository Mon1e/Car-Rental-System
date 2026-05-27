<?php
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        redirect('auth/login.php');
    }
}

function require_admin() {
    require_login();
    if ($_SESSION['role'] !== 'admin') {
        redirect('user/dashboard.php');
    }
}

function require_user() {
    require_login();
    if ($_SESSION['role'] !== 'user') {
        redirect('admin/dashboard.php');
    }
}
?>
