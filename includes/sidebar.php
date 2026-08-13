<?php
// includes/sidebar.php
require_once __DIR__ . '/../config/database.php';
$pdo = Database::getConnection();

$pending_count = 0;
if (isLoggedIn()) {
    $workspace_id = $_SESSION['workspace_id'];
    $sql = "SELECT COUNT(*) FROM orders WHERE workspace_id = :workspace_id AND status = 'pending'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':workspace_id' => $workspace_id]);
    $pending_count = (int)$stmt->fetchColumn();
}

$current_page = basename($_SERVER['PHP_SELF']);
$current_dir  = basename(dirname($_SERVER['PHP_SELF']));

$active_menu = match ($current_dir) {
    'dashboard'  => ($current_page === 'index.php') ? 'dashboard' : '',
    'orders'     => 'orders',
    'services'   => 'services',
    'history'    => 'history',
    'moderators' => 'moderators',
    'reports'    => 'reports',
    'profile'    => 'profile',
    'settings'   => 'settings',
    'logs'       => 'logs',
    default      => '',
};

// Helper function untuk class menu aktif
function nav_class($menu_name, $active_menu) {
    $is_active = ($menu_name === $active_menu);
    $base = "group flex items-center px-3.5 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 ease-in-out ";
    if ($is_active) {
        return $base . "bg-white/15 text-white shadow-sm ring-1 ring-white/20 backdrop-blur-sm";
    }
    return $base . "text-emerald-100/70 hover:bg-white/10 hover:text-white";
}

$ws_logo  = $_SESSION['workspace_logo'] ?? '';
$ws_name  = $_SESSION['workspace_name'] ?? 'StreamDash';
$upload_dir_path = __DIR__ . '/../assets/uploads/';
?>



<!-- Header Bar Khusus Mobile -->
<div class="md:hidden flex items-center justify-between bg-brand-primary text-white p-4 sticky top-0 z-40 shadow-md">
    <div class="flex items-center space-x-3">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center shadow-md shadow-[#1D4533]/20 overflow-hidden p-1.5" style="background-color: #1D4533;">
            <?php if (!empty($ws_logo) && file_exists($upload_dir_path . $ws_logo)): ?>
                <img src="<?= base_url('assets/uploads/' . e($ws_logo)) ?>" alt="Logo" class="w-full h-full object-contain">
            <?php else: ?>
                <span class="text-xs font-black text-white"><?= strtoupper(substr($ws_name, 0, 2)) ?></span>
            <?php endif; ?>
        </div>
        <span class="font-bold text-lg tracking-wide"><?= e($ws_name) ?></span>
    </div>
    <button id="mobileMenuBtn" class="p-2 rounded-lg bg-white/10 hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-white/30">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
</div>

<!-- Backdrop Overlay Mobile -->
<div id="sidebarBackdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 hidden md:hidden transition-opacity duration-300"></div>

<!-- Sidebar Drawer -->
<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-brand-primary text-white flex flex-col justify-between transform -translate-x-full md:translate-x-0 md:static transition-transform duration-300 ease-in-out shadow-2xl md:shadow-none min-h-screen">
    
    <div>
        <!-- Brand Header -->
        <div class="p-5 border-b border-white/10 flex items-center justify-between">
            <div class="flex items-center space-x-3 overflow-hidden">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shadow-md shadow-[#1D4533]/20 overflow-hidden p-1.5 flex-shrink-0" style="background-color: #1D4533;">
                    <?php 
                    $custom_logo_path = !empty($ws_logo) ? $upload_dir_path . $ws_logo : '';
                    if (!empty($ws_logo) && file_exists($custom_logo_path)): 
                    ?>
                        <img src="<?= base_url('assets/uploads/' . e($ws_logo)) ?>" alt="Logo Workspace" class="w-full h-full object-contain">
                    <?php else: ?>
                        <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo Default" class="w-full h-full object-contain">
                    <?php endif; ?>
                </div>
                <div class="truncate">
                    <h1 class="text-sm font-bold tracking-wider leading-snug truncate"><?= e($ws_name) ?></h1>
                    <span class="text-[10px] font-medium text-emerald-200/60 uppercase tracking-widest block">MLBB Management</span>
                </div>
            </div>
            <!-- Close Button (Mobile Only) -->
            <button id="closeSidebarBtn" class="md:hidden text-emerald-200/70 hover:text-white p-1 flex-shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Navigation Links -->
        <nav class="p-3 space-y-6">
            <!-- Main Menu Section -->
            <div>
                <div class="px-3 mb-2 text-[10px] font-semibold text-emerald-200/50 uppercase tracking-wider">Menu Utama</div>
                <ul class="space-y-1.5">
                    <li>
                        <a href="<?= base_url('modules/dashboard/index.php') ?>" class="<?= nav_class('dashboard', $active_menu) ?>">
                          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
  <path d="M19.006 3.705a.75.75 0 1 0-.512-1.41L6 6.838V3a.75.75 0 0 0-.75-.75h-1.5A.75.75 0 0 0 3 3v4.93l-1.006.365a.75.75 0 0 0 .512 1.41l16.5-6Z" />
  <path fill-rule="evenodd" d="M3.019 11.114 18 5.667v3.421l4.006 1.457a.75.75 0 1 1-.512 1.41l-.494-.18v8.475h.75a.75.75 0 0 1 0 1.5H2.25a.75.75 0 0 1 0-1.5H3v-9.129l.019-.007ZM18 20.25v-9.566l1.5.546v9.02H18Zm-9-6a.75.75 0 0 0-.75.75v4.5c0 .414.336.75.75.75h3a.75.75 0 0 0 .75-.75V15a.75.75 0 0 0-.75-.75H9Z" clip-rule="evenodd" />
</svg>
<br>

                          <span class="ml-3"> Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('modules/orders/index.php') ?>" class="<?= nav_class('orders', $active_menu) ?> justify-between">
                            <div class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
  <path fill-rule="evenodd" d="M7.5 6v.75H5.513c-.96 0-1.764.724-1.865 1.679l-1.263 12A1.875 1.875 0 0 0 4.25 22.5h15.5a1.875 1.875 0 0 0 1.865-2.071l-1.263-12a1.875 1.875 0 0 0-1.865-1.679H16.5V6a4.5 4.5 0 1 0-9 0ZM12 3a3 3 0 0 0-3 3v.75h6V6a3 3 0 0 0-3-3Zm-3 8.25a3 3 0 1 0 6 0v-.75a.75.75 0 0 1 1.5 0v.75a4.5 4.5 0 1 1-9 0v-.75a.75.75 0 0 1 1.5 0v.75Z" clip-rule="evenodd" />
</svg>

                                <span class="ml-3">Orders</span>
                            </div>
                            <?php if ($pending_count > 0): ?>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-amber-400 text-slate-900 shadow-sm animate-pulse">
                                    <?= $pending_count ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>
                    
                    <?php if (hasRole('OWNER')): ?>
                        <!-- Menu Services hanya untuk OWNER -->
                        <li>
                            <a href="<?= base_url('modules/services/index.php') ?>" class="<?= nav_class('services', $active_menu) ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
  <path fill-rule="evenodd" d="M12 6.75a5.25 5.25 0 0 1 6.775-5.025.75.75 0 0 1 .313 1.248l-3.32 3.319c.063.475.276.934.641 1.299.365.365.824.578 1.3.64l3.318-3.319a.75.75 0 0 1 1.248.313 5.25 5.25 0 0 1-5.472 6.756c-1.018-.086-1.87.1-2.309.634L7.344 21.3A3.298 3.298 0 1 1 2.7 16.657l8.684-7.151c.533-.44.72-1.291.634-2.309A5.342 5.342 0 0 1 12 6.75ZM4.117 19.125a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75h-.008a.75.75 0 0 1-.75-.75v-.008Z" clip-rule="evenodd" />
  <path d="m10.076 8.64-2.201-2.2V4.874a.75.75 0 0 0-.364-.643l-3.75-2.25a.75.75 0 0 0-.916.113l-.75.75a.75.75 0 0 0-.113.916l2.25 3.75a.75.75 0 0 0 .643.364h1.564l2.062 2.062 1.575-1.297Z" />
  <path fill-rule="evenodd" d="m12.556 17.329 4.183 4.182a3.375 3.375 0 0 0 4.773-4.773l-3.306-3.305a6.803 6.803 0 0 1-1.53.043c-.394-.034-.682-.006-.867.042a.589.589 0 0 0-.167.063l-3.086 3.748Zm3.414-1.36a.75.75 0 0 1 1.06 0l1.875 1.876a.75.75 0 1 1-1.06 1.06L15.97 17.03a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
</svg>

                                <span class="ml-3">Services</span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <li>
                        <a href="<?= base_url('modules/history/index.php') ?>" class="<?= nav_class('history', $active_menu) ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
  <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25ZM12.75 6a.75.75 0 0 0-1.5 0v6c0 .414.336.75.75.75h4.5a.75.75 0 0 0 0-1.5h-3.75V6Z" clip-rule="evenodd" />
</svg>
                            <span class="ml-3">History</span>
                        </a>
                    </li>

                    <?php if (hasRole('OWNER')): ?>
                        <!-- Laporan hanya untuk OWNER -->
                        <li>
                            <a href="<?= base_url('modules/reports/index.php') ?>" class="<?= nav_class('reports', $active_menu) ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
  <path fill-rule="evenodd" d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0 0 16.5 9h-1.875a1.875 1.875 0 0 1-1.875-1.875V5.25A3.75 3.75 0 0 0 9 1.5H5.625ZM7.5 15a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5A.75.75 0 0 1 7.5 15Zm.75 2.25a.75.75 0 0 0 0 1.5H12a.75.75 0 0 0 0-1.5H8.25Z" clip-rule="evenodd" />
  <path d="M12.971 1.816A5.23 5.23 0 0 1 14.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 0 1 3.434 1.279 9.768 9.768 0 0 0-6.963-6.963Z" />
</svg>

                                <span class="ml-3">Laporan</span>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Management Section -->
            <div>
                <div class="px-3 mb-2 text-[10px] font-semibold text-emerald-200/50 uppercase tracking-wider">Pengaturan & Tim</div>
                <ul class="space-y-1.5">
                    <?php if (hasRole('OWNER')): ?>
                        <!-- Menu Moderators hanya untuk OWNER -->
                        <li>
                            <a href="<?= base_url('modules/moderators/index.php') ?>" class="<?= nav_class('moderators', $active_menu) ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
  <path fill-rule="evenodd" d="M8.25 6.75a3.75 3.75 0 1 1 7.5 0 3.75 3.75 0 0 1-7.5 0ZM15.75 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM2.25 9.75a3 3 0 1 1 6 0 3 3 0 0 1-6 0ZM6.31 15.117A6.745 6.745 0 0 1 12 12a6.745 6.745 0 0 1 6.709 7.498.75.75 0 0 1-.372.568A12.696 12.696 0 0 1 12 21.75c-2.305 0-4.47-.612-6.337-1.684a.75.75 0 0 1-.372-.568 6.787 6.787 0 0 1 1.019-4.38Z" clip-rule="evenodd" />
  <path d="M5.082 14.254a8.287 8.287 0 0 0-1.308 5.135 9.687 9.687 0 0 1-1.764-.44l-.115-.04a.563.563 0 0 1-.373-.487l-.01-.121a3.75 3.75 0 0 1 3.57-4.047ZM20.226 19.389a8.287 8.287 0 0 0-1.308-5.135 3.75 3.75 0 0 1 3.57 4.047l-.01.121a.563.563 0 0 1-.373.486l-.115.04c-.567.2-1.156.349-1.764.441Z" />
</svg>
                                <span class="ml-3">Moderators</span>
                            </a>
                        </li>
                    <?php endif; ?>
                    <li>
                        <a href="<?= base_url('modules/profile/index.php') ?>" class="<?= nav_class('profile', $active_menu) ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
  <path fill-rule="evenodd" d="M18.685 19.097A9.723 9.723 0 0 0 21.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 0 0 3.065 7.097A9.716 9.716 0 0 0 12 21.75a9.716 9.716 0 0 0 6.685-2.653Zm-12.54-1.285A7.486 7.486 0 0 1 12 15a7.486 7.486 0 0 1 5.855 2.812A8.224 8.224 0 0 1 12 20.25a8.224 8.224 0 0 1-5.855-2.438ZM15.75 9a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" clip-rule="evenodd" />
</svg>
                            <span class="ml-3">Profile</span>
                        </a>
                    </li>
                    
                    <?php if (hasRole('OWNER')): ?>
                        <!-- Settings hanya untuk OWNER -->
                        <li>
                            <a href="<?= base_url('modules/settings/index.php') ?>" class="<?= nav_class('settings', $active_menu) ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
  <path fill-rule="evenodd" d="M11.078 2.25c-.917 0-1.699.663-1.85 1.567L9.05 4.889c-.02.12-.115.26-.297.348a7.493 7.493 0 0 0-.986.57c-.166.115-.334.126-.45.083L6.3 5.508a1.875 1.875 0 0 0-2.282.819l-.922 1.597a1.875 1.875 0 0 0 .432 2.385l.84.692c.095.078.17.229.154.43a7.598 7.598 0 0 0 0 1.139c.015.2-.059.352-.153.43l-.841.692a1.875 1.875 0 0 0-.432 2.385l.922 1.597a1.875 1.875 0 0 0 2.282.818l1.019-.382c.115-.043.283-.031.45.082.312.214.641.405.985.57.182.088.277.228.297.35l.178 1.071c.151.904.933 1.567 1.85 1.567h1.844c.916 0 1.699-.663 1.85-1.567l.178-1.072c.02-.12.114-.26.297-.349.344-.165.673-.356.985-.57.167-.114.335-.125.45-.082l1.02.382a1.875 1.875 0 0 0 2.28-.819l.923-1.597a1.875 1.875 0 0 0-.432-2.385l-.84-.692c-.095-.078-.17-.229-.154-.43a7.614 7.614 0 0 0 0-1.139c-.016-.2.059-.352.153-.43l.84-.692c.708-.582.891-1.59.433-2.385l-.922-1.597a1.875 1.875 0 0 0-2.282-.818l-1.02.382c-.114.043-.282.031-.449-.083a7.49 7.49 0 0 0-.985-.57c-.183-.087-.277-.227-.297-.348l-.179-1.072a1.875 1.875 0 0 0-1.85-1.567h-1.843ZM12 15.75a3.75 3.75 0 1 0 0-7.5 3.75 3.75 0 0 0 0 7.5Z" clip-rule="evenodd" />
</svg>

                                <span class="ml-3">Settings</span>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if (hasRole('OWNER')): ?>
                        <!-- Menu Activity Logs hanya untuk OWNER -->
                        <li>
                            <a href="<?= base_url('modules/logs/index.php') ?>" class="<?= nav_class('logs', $active_menu) ?>">
                                <svg class="w-5 h-5 mr-3 opacity-80 group-hover:opacity-100 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span>Activity Logs</span>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>
    </div>

    <!-- User & Logout Footer -->
    <div class="p-3 border-t border-white/10 bg-black/10">
        <div class="flex items-center justify-between px-2 py-1.5">
            <div class="flex items-center space-x-2.5 overflow-hidden">
                <div class="w-8 h-8 rounded-full bg-emerald-300/20 ring-1 ring-emerald-300/40 flex items-center justify-center font-bold text-xs text-emerald-200 flex-shrink-0">
                    <?= strtoupper(substr($_SESSION['username'] ?? 'U', 0, 1)) ?>
                </div>
                <div class="truncate">
                    <p class="text-xs font-semibold text-white truncate"><?= e($_SESSION['name'] ?? $_SESSION['username'] ?? 'User') ?></p>
                    <p class="text-[10px] text-emerald-200/60 uppercase font-medium tracking-wide"><?= e($_SESSION['role'] ?? 'Role') ?></p>
                </div>
            </div>
            <a href="<?= base_url('modules/auth/logout.php') ?>" title="Logout" class="p-1.5 rounded-lg text-rose-300/80 hover:text-rose-200 hover:bg-rose-500/20 transition-colors flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            </a>
        </div>
    </div>
</aside>

<!-- Main Container Wrap -->
<div class="flex-1 min-w-0 flex flex-col min-h-screen bg-brand-bg">
    <main class="flex-1 p-4 md:p-6 lg:p-8 overflow-y-auto">
        <?php if (isset($_SESSION['flash_message'])): ?>
            <div class="mb-6 p-4 rounded-xl shadow-sm border flex items-center justify-between <?= ($_SESSION['flash_type'] ?? 'success') === 'success' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-rose-50 border-rose-200 text-rose-800' ?>">
                <div class="flex items-center space-x-3">
                    <?php if (($_SESSION['flash_type'] ?? 'success') === 'success'): ?>
                        <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <?php else: ?>
                        <svg class="w-5 h-5 text-rose-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                    <?php endif; ?>
                    <span class="text-sm font-medium"><?= e($_SESSION['flash_message']); ?></span>
                </div>
            </div>
            <?php unset($_SESSION['flash_message'], $_SESSION['flash_type']); ?>
        <?php endif; ?>

<!-- Script untuk Toggle Mobile Sidebar -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const closeSidebarBtn = document.getElementById('closeSidebarBtn');
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebarBackdrop');

    function toggleSidebar() {
        sidebar.classList.toggle('-translate-x-full');
        backdrop.classList.toggle('hidden');
    }

    if (mobileMenuBtn) mobileMenuBtn.addEventListener('click', toggleSidebar);
    if (closeSidebarBtn) closeSidebarBtn.addEventListener('click', toggleSidebar);
    if (backdrop) backdrop.addEventListener('click', toggleSidebar);
});
</script>
<script
  src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.9.4/dist/dotlottie-wc.js"
  type="module"
></script>
<script
  src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.9.4/dist/dotlottie-wc.js"
  type="module"
></script>
<script
  src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.9.4/dist/dotlottie-wc.js"
  type="module"
></script>