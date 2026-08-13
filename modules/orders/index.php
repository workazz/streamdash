<?php
// modules/orders/index.php
$page_title = 'Daftar Order';
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';

if (!isLoggedIn()) {
    redirect(base_url('modules/auth/login.php'));
}

$workspace_id = $_SESSION['workspace_id'];
$pdo = Database::getConnection();

// Filter State
$status_filter = $_GET['status'] ?? '';
$search = trim($_GET['search'] ?? '');

$params = [':workspace_id' => $workspace_id];
$sql = "SELECT o.*, u.name as creator_name, s.name as service_name 
        FROM orders o
        LEFT JOIN users u ON o.created_by_user_id = u.id
        LEFT JOIN services s ON o.service_id = s.id
        WHERE o.workspace_id = :workspace_id";

if (!empty($status_filter) && in_array($status_filter, ['pending','processing','completed','cancelled'])) {
    $sql .= " AND o.status = :status";
    $params[':status'] = $status_filter;
}

if (!empty($search)) {
    $sql .= " AND (o.invoice_number LIKE :search1 OR o.mlbb_id LIKE :search2 OR o.nickname LIKE :search3)";
    $params[':search1'] = '%' . $search . '%';
    $params[':search2'] = '%' . $search . '%';
    $params[':search3'] = '%' . $search . '%';
}

$sql .= " ORDER BY o.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

// Include Layout Header & Sidebar
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="space-y-6">
    <!-- Header & Action Title -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-brand-primary/10">
        <div>
            <div class="flex items-center space-x-3">
                <h1 class="text-2xl font-extrabold text-brand-primary tracking-tight">Daftar Order</h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-brand-primary/10 text-brand-primary">
                    <?= number_format(count($orders)) ?> Total
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">Kelola seluruh antrean order, status mabar, pilot, dan donasi streamer.</p>
        </div>
        <div>
            <a href="<?= base_url('modules/orders/create.php') ?>" class="btn-primary inline-flex items-center space-x-2 w-full sm:w-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Order Baru</span>
            </a>
        </div>
    </div>

    <!-- Filter & Search Panel -->
    <div class="card p-4">
        <form method="GET" class="flex flex-col sm:flex-row flex-wrap items-center justify-between gap-3">
            <div class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto flex-1">
                <!-- Dropdown Status Filter -->
                <div class="w-full sm:w-48">
                    <select name="status" class="input-field py-2 text-xs">
                        <option value="">Semua Status</option>
                        <option value="pending" <?= $status_filter === 'pending' ? 'selected' : '' ?>>Pending (Antrean)</option>
                        <option value="processing" <?= $status_filter === 'processing' ? 'selected' : '' ?>>Processing (Diproses)</option>
                        <option value="completed" <?= $status_filter === 'completed' ? 'selected' : '' ?>>Completed (Selesai)</option>
                        <option value="cancelled" <?= $status_filter === 'cancelled' ? 'selected' : '' ?>>Cancelled (Batal)</option>
                    </select>
                </div>

                <!-- Input Pencarian -->
                <div class="relative w-full sm:w-72">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <input type="text" name="search" placeholder="Cari Invoice, ID ML, Nickname..." value="<?= e($search) ?>" class="input-field pl-9 py-2 text-xs">
                </div>

                <!-- Tombol Submit & Reset -->
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <button type="submit" class="btn-primary py-2 px-4 text-xs inline-flex items-center space-x-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        <span>Filter</span>
                    </button>

                    <?php if (!empty($status_filter) || !empty($search)): ?>
                        <a href="<?= base_url('modules/orders/index.php') ?>" class="px-3 py-2 text-xs font-semibold text-slate-500 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">
                            Reset
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>

    <!-- Data Table Container -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-3 px-4">Invoice</th>
                        <th class="py-3 px-4">Account MLBB</th>
                        <th class="py-3 px-4">Layanan</th>
                        <th class="py-3 px-4">Nominal</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Dibuat Oleh</th>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <?php if (count($orders) > 0): ?>
                        <?php foreach ($orders as $order): ?>
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <!-- Invoice Number -->
                                <td class="py-3 px-4 font-bold text-brand-primary">
                                    <div class="flex items-center space-x-1.5">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                                        <span><?= e($order['invoice_number']) ?></span>
                                    </div>
                                </td>

                                <!-- Nickname & ID MLBB -->
                                <td class="py-3 px-4">
                                    <span class="font-bold text-slate-800 block text-sm"><?= e($order['nickname']) ?></span>
                                    <span class="text-[11px] font-mono text-slate-400 block mt-0.5">ID: <?= e($order['mlbb_id']) ?></span>
                                </td>

                                <!-- Service Name -->
                                <td class="py-3 px-4">
                                    <span class="font-medium text-slate-700 bg-slate-100 px-2.5 py-1 rounded-lg inline-block border border-slate-200/50">
                                        <?= e($order['service_name'] ?? 'Custom Service') ?>
                                    </span>
                                </td>

                                <!-- Price -->
                                <td class="py-3 px-4 font-extrabold text-slate-800">
                                    Rp <?= number_format($order['price'], 0, ',', '.') ?>
                                </td>

                                <!-- Status Badge -->
                                <td class="py-3 px-4">
                                    <?php
                                    $badgeStyle = match($order['status']) {
                                        'completed'  => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                        'pending'    => 'bg-amber-100 text-amber-800 border-amber-200 animate-pulse',
                                        'processing' => 'bg-sky-100 text-sky-800 border-sky-200',
                                        'cancelled'  => 'bg-rose-100 text-rose-800 border-rose-200',
                                        default      => 'bg-slate-100 text-slate-800 border-slate-200',
                                    };
                                    ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold border <?= $badgeStyle ?>">
                                        <?= ucfirst($order['status']) ?>
                                    </span>
                                </td>

                                <!-- Creator -->
                                <td class="py-3 px-4 text-slate-600">
                                    <div class="flex items-center space-x-1.5">
                                        <div class="w-5 h-5 rounded-full bg-brand-primary/10 text-brand-primary flex items-center justify-center font-bold text-[10px]">
                                            <?= strtoupper(substr($order['creator_name'] ?? 'U', 0, 1)) ?>
                                        </div>
                                        <span class="font-medium"><?= e($order['creator_name'] ?? 'System') ?></span>
                                    </div>
                                </td>

                                <!-- Date -->
                                <td class="py-3 px-4 text-slate-500 whitespace-nowrap">
                                    <?= date('d/m/Y', strtotime($order['created_at'])) ?>
                                    <span class="block text-[10px] text-slate-400"><?= date('H:i', strtotime($order['created_at'])) ?> WIB</span>
                                </td>

                                <!-- Action Buttons -->
                                <td class="py-3 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center justify-center space-x-1">
                                        <!-- Ubah Status Button -->
                                        <a href="<?= base_url('modules/orders/update_status.php?id=' . $order['id']) ?>" title="Ubah Status" class="p-1.5 rounded-lg text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                        </a>

                                        <!-- Edit Order Button -->
                                        <a href="<?= base_url('modules/orders/edit.php?id=' . $order['id']) ?>" title="Edit Order" class="p-1.5 rounded-lg text-sky-700 bg-sky-50 hover:bg-sky-100 border border-sky-200 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>

                                        <!-- Delete Button (Owner or Creator) -->
                                        <?php if (hasRole('OWNER') || $_SESSION['user_id'] == $order['created_by_user_id']): ?>
                                            <a href="<?= base_url('modules/orders/delete.php?id=' . $order['id']) ?>" title="Hapus Order" onclick="return confirm('Apakah Anda yakin ingin menghapus order #<?= e($order['invoice_number']) ?>?')" class="p-1.5 rounded-lg text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Empty State -->
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400">
                                <div class="w-12 h-12 mx-auto mb-3 text-slate-300">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                </div>
                                <p class="text-sm font-semibold text-slate-600">Tidak ada order yang ditemukan.</p>
                                <p class="text-xs text-slate-400 mt-1">Coba ubah kata kunci pencarian atau filter status.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>