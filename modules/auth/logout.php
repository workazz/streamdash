<?php
// modules/auth/logout.php
require_once __DIR__ . '/../../config/app.php';

// Hapus semua data session
$_SESSION = array();
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

// Redirect ke login
redirect(base_url('modules/auth/login.php'), 'Anda telah logout.', 'success');