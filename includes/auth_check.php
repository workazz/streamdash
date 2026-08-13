<?php
// includes/auth_check.php
// Cek login dan role, redirect jika tidak sesuai

if (!isLoggedIn()) {
    redirect(base_url('modules/auth/login.php'));
}

// Opsional: cek role tertentu
function requireRole($role) {
    if (!hasRole($role)) {
        redirect(base_url('modules/dashboard/index.php'), 'Anda tidak memiliki akses.', 'error');
    }
}
?>