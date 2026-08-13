<?php
// config/app.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =============================================
// 1. Tentukan BASE_URL absolut
// =============================================
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
// Sesuaikan dengan folder proyek Anda (misal: '/streamdash' atau '' jika di root)
$basePath = '/streamdash'; // <-- GANTI jika folder berbeda
define('BASE_URL', $protocol . '://' . $host . $basePath . '/');

// =============================================
// 2. Konstanta warna
// =============================================
define('COLOR_PRIMARY', '#1D4533');
define('COLOR_BG', '#F7EAE0');
define('COLOR_DARK', '#122C21');
define('COLOR_LIGHT', '#E3EFEA');

// =============================================
// 3. Helper functions
// =============================================
function base_url($path = '') {
    return BASE_URL . ltrim($path, '/');
}

function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['workspace_id']);
}

function hasRole($requiredRole) {
    if (!isLoggedIn()) return false;
    return isset($_SESSION['role']) && $_SESSION['role'] === $requiredRole;
}

function getCurrentUser() {
    if (!isLoggedIn()) return null;
    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'],
        'username' => $_SESSION['username'],
        'role' => $_SESSION['role'],
        'workspace_id' => $_SESSION['workspace_id'],
        'workspace_name' => $_SESSION['workspace_name'] ?? '',
        'workspace_logo' => $_SESSION['workspace_logo'] ?? null,
    ];
}

function logActivity($pdo, $workspace_id, $user_id, $action) {
    $sql = "INSERT INTO activity_logs (workspace_id, user_id, action) VALUES (:workspace_id, :user_id, :action)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':workspace_id' => $workspace_id,
        ':user_id'      => $user_id,
        ':action'       => $action,
    ]);
}

function redirect($url, $message = null, $type = 'success') {
    if ($message) {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $type;
    }
    header('Location: ' . $url);
    exit;
}