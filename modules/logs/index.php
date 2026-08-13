<?php
// modules/logs/index.php
$page_title = 'Audit Activity Log';
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';

if (!isLoggedIn()) {
    redirect(base_url('modules/auth/login.php'));
}

// Hanya OWNER yang boleh mengakses Audit Activity Log
if (!hasRole('OWNER')) {
    redirect(base_url('modules/dashboard/index.php'), 'Akses ditolak. Fitur audit log khusus Owner.', 'error');
}

$workspace_id = $_SESSION['workspace_id'];
$pdo = Database::getConnection();

// Parameter Filter
$user_filter = (int)($_GET['user_id'] ?? 0);
$date_filter = trim($_GET['date'] ?? '');

$params = [':workspace_id' => $workspace_id];
$sql = "SELECT al.*, u.name as user_name, u.username, u.role
        FROM activity_logs al
        JOIN users u ON al.user_id = u.id
        WHERE al.workspace_id = :workspace_id";

if ($user_filter > 0) {
    $sql .= " AND al.user_id = :user_id";
    $params[':user_id'] = $user_filter;
}

if (!empty($date_filter)) {
    $sql .= " AND DATE(al.created_at) = :date";
    $params[':date'] = $date_filter;
}

$sql .= " ORDER BY al.created_at DESC LIMIT 100";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$logs = $stmt->fetchAll();

// Ambil daftar user untuk opsi filter
$usersStmt = $pdo->prepare("SELECT id, name, username FROM users WHERE workspace_id = :workspace_id ORDER BY name ASC");
$usersStmt->execute([':workspace_id' => $workspace_id]);
$userList = $usersStmt->fetchAll();

// Render Layout Header & Sidebar Template
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="space-y-6">
    <!-- Header Page Banner -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-brand-primary/10">
        <div>
            <div class="flex items-center space-x-3">
                <h1 class="text-2xl font-extrabold text-brand-primary tracking-tight">Audit Activity Log</h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-brand-primary/10 text-brand-primary">
                    <?= number_format(count($logs)) ?> Log Terakhir
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">Rekam jejak dan riwayat aktivitas seluruh anggota tim di workspace ini.</p>
        </div>
    </div>

    <!-- Filter Bar Card -->
    <div class="card p-4">
        <form method="GET" action="" class="flex flex-col sm:flex-row flex-wrap items-end justify-between gap-4">
            <div class="flex flex-col sm:flex-row flex-wrap items-end gap-3 w-full sm:w-auto flex-1">
                <!-- Dropdown User Filter -->
                <div class="w-full sm:w-56">
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Filter Pengguna</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <select name="user_id" class="input-field pl-9 py-2 text-xs">
                            <option value="">Semua Pengguna</option>
                            <?php foreach ($userList as $u): ?>
                                <option value="<?= $u['id'] ?>" <?= $user_filter === (int)$u['id'] ? 'selected' : '' ?>>
                                    <?= e($u['name']) ?> (@<?= e($u['username']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Input Date Filter -->
                <div class="w-full sm:w-48">
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Tanggal Spesifik</label>
                    <div class="relative">
                        <input type="date" name="date" value="<?= e($date_filter) ?>" class="input-field py-1.5 text-xs">
                    </div>
                </div>
            </div>

            <!-- Filter Action Buttons -->
            <div class="flex items-center gap-2 w-full sm:w-auto justify-end">
                <button type="submit" class="btn-primary py-2 px-4 text-xs inline-flex items-center space-x-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    <span>Filter Log</span>
                </button>
                <a href="<?= base_url('modules/logs/index.php') ?>" class="px-3 py-2 text-xs font-semibold text-slate-500 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Table Container Card -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-3 px-4">Pengguna</th>
                        <th class="py-3 px-4">Deskripsi Aktivitas</th>
                        <th class="py-3 px-4">Waktu Kejadian</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <?php if (count($logs) > 0): ?>
                        <?php foreach ($logs as $log): ?>
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <!-- User Info -->
                                <td class="py-3.5 px-4 font-bold text-slate-800 whitespace-nowrap">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 rounded-xl bg-brand-primary/10 text-brand-primary flex items-center justify-center font-extrabold text-xs flex-shrink-0">
                                            <?= strtoupper(substr($log['user_name'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <span class="text-xs block text-slate-800 font-bold"><?= e($log['user_name']) ?></span>
                                            <span class="text-[10px] text-slate-400 font-mono block">@<?= e($log['username']) ?></span>
                                        </div>
                                    </div>
                                </td>

                                <!-- Activity Action -->
                                <td class="py-3.5 px-4 text-slate-700">
                                    <span class="inline-block px-2.5 py-1 bg-slate-100 border border-slate-200/60 rounded-lg text-xs font-medium text-slate-800">
                                        <?= e($log['action']) ?>
                                    </span>
                                </td>

                                <!-- Date & Time -->
                                <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                                    <div class="flex items-center space-x-1.5">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span><?= date('d/m/Y H:i:s', strtotime($log['created_at'])) ?> WIB</span>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Empty State -->
                        <tr>
                            <td colspan="3" class="py-12 text-center text-slate-400">
                                <div class="w-12 h-12 mx-auto mb-3 text-slate-300">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                                </div>
                                <p class="text-sm font-semibold text-slate-600">Tidak ada log aktivitas tercatat.</p>
                                <p class="text-xs text-slate-400 mt-1">Coba sesuaikan filter pengguna atau tanggal pencarian kamu.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>