<?php
// modules/history/index.php
$page_title = 'Riwayat Order';
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';

if (!isLoggedIn()) {
    redirect(base_url('modules/auth/login.php'));
}

$workspace_id = $_SESSION['workspace_id'];
$pdo = Database::getConnection();

// Parameter Filter
$filter     = $_GET['filter'] ?? 'today';
$start_date = trim($_GET['start_date'] ?? '');
$end_date   = trim($_GET['end_date'] ?? '');
$search     = trim($_GET['search'] ?? '');

$date_condition = '';
$params = [':workspace_id' => $workspace_id];

// Tentukan filter rentang tanggal
switch ($filter) {
    case 'today':
        $date_condition = "DATE(o.created_at) = CURDATE()";
        break;
    case 'week':
        $date_condition = "YEARWEEK(o.created_at, 1) = YEARWEEK(CURDATE(), 1)";
        break;
    case 'month':
        $date_condition = "MONTH(o.created_at) = MONTH(CURDATE()) AND YEAR(o.created_at) = YEAR(CURDATE())";
        break;
    case 'custom':
        if (!empty($start_date) && !empty($end_date)) {
            $date_condition = "DATE(o.created_at) BETWEEN :start_date AND :end_date";
            $params[':start_date'] = $start_date;
            $params[':end_date']   = $end_date;
        } else {
            $date_condition = "DATE(o.created_at) = CURDATE()";
        }
        break;
    default:
        $date_condition = "DATE(o.created_at) = CURDATE()";
}

// Kondisi pencarian (Gunakan nama parameter berbeda untuk keamanan PDO)
$search_condition = '';
if (!empty($search)) {
    $search_condition = "AND (o.invoice_number LIKE :search1 OR o.mlbb_id LIKE :search2 OR o.nickname LIKE :search3)";
    $params[':search1'] = '%' . $search . '%';
    $params[':search2'] = '%' . $search . '%';
    $params[':search3'] = '%' . $search . '%';
}

$sql = "SELECT o.*, u.name as creator_name, s.name as service_name 
        FROM orders o
        LEFT JOIN users u ON o.created_by_user_id = u.id
        LEFT JOIN services s ON o.service_id = s.id
        WHERE o.workspace_id = :workspace_id AND {$date_condition} {$search_condition}
        ORDER BY o.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

// Kalkulasi statistik hasil filter
$filtered_total     = count($orders);
$filtered_revenue   = 0;
$filtered_completed = 0;

foreach ($orders as $ord) {
    if ($ord['status'] === 'completed') {
        $filtered_revenue += (float)$ord['price'];
        $filtered_completed++;
    }
}

// Render Header & Sidebar Template
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="space-y-6">
    <!-- Header Page Banner -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-brand-primary/10">
        <div>
            <div class="flex items-center space-x-3">
                <h1 class="text-2xl font-extrabold text-brand-primary tracking-tight">Riwayat Order</h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-brand-primary/10 text-brand-primary">
                    <?= number_format($filtered_total) ?> Data
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">Arsip dan histori seluruh transaksi mabar, joki, serta donasi berdasarkan periode waktu.</p>
        </div>
    </div>

    <!-- Ringkasan Filter Stats (Mini Cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="card p-4 flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Total Transaksi Selesai</span>
                <span class="text-xl font-extrabold text-brand-primary mt-0.5 block">Rp <?= number_format($filtered_revenue, 0, ',', '.') ?></span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-100/60 text-emerald-800 flex items-center justify-center font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <div class="card p-4 flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Total Record Order</span>
                <span class="text-xl font-extrabold text-brand-primary mt-0.5 block"><?= number_format($filtered_total) ?> Order</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-teal-100/60 text-teal-800 flex items-center justify-center font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
        </div>

        <div class="card p-4 flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Order Completed</span>
                <span class="text-xl font-extrabold text-brand-primary mt-0.5 block"><?= number_format($filtered_completed) ?> Order</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-sky-100/60 text-sky-800 flex items-center justify-center font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>

    <!-- Filter Bar Card -->
    <div class="card p-4">
        <form method="GET" action="" class="flex flex-col md:flex-row flex-wrap items-end justify-between gap-4">
            <div class="flex flex-col sm:flex-row flex-wrap items-end gap-3 w-full md:w-auto flex-1">
                <!-- Dropdown Filter Periode -->
                <div class="w-full sm:w-40">
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Periode Waktu</label>
                    <select name="filter" class="input-field py-2 text-xs">
                        <option value="today" <?= $filter === 'today' ? 'selected' : '' ?>>Hari Ini</option>
                        <option value="week" <?= $filter === 'week' ? 'selected' : '' ?>>Minggu Ini</option>
                        <option value="month" <?= $filter === 'month' ? 'selected' : '' ?>>Bulan Ini</option>
                        <option value="custom" <?= $filter === 'custom' ? 'selected' : '' ?>>Rentang Kustom</option>
                    </select>
                </div>

                <!-- Inputs Custom Date Range (Toggle via JS) -->
                <div id="custom-date" class="flex items-center gap-2 w-full sm:w-auto <?= $filter !== 'custom' ? 'hidden' : '' ?>">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Dari Tanggal</label>
                        <input type="date" name="start_date" value="<?= e($start_date) ?>" class="input-field py-1.5 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="<?= e($end_date) ?>" class="input-field py-1.5 text-xs">
                    </div>
                </div>

                <!-- Input Search -->
                <div class="w-full sm:w-64">
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Pencarian</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <input type="text" name="search" placeholder="Invoice / ID ML / Nickname" value="<?= e($search) ?>" class="input-field pl-9 py-2 text-xs">
                    </div>
                </div>
            </div>

            <!-- Filter Buttons -->
            <div class="flex items-center gap-2 w-full md:w-auto justify-end">
                <button type="submit" class="btn-primary py-2 px-4 text-xs inline-flex items-center space-x-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                    <span>Terapkan Filter</span>
                </button>
                <a href="<?= base_url('modules/history/index.php') ?>" class="px-3 py-2 text-xs font-semibold text-slate-500 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">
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
                        <th class="py-3 px-4">Invoice</th>
                        <th class="py-3 px-4">Account MLBB</th>
                        <th class="py-3 px-4">Layanan</th>
                        <th class="py-3 px-4">Nominal</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Dibuat Oleh</th>
                        <th class="py-3 px-4">Waktu Buat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <?php if (count($orders) > 0): ?>
                        <?php foreach ($orders as $order): ?>
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <!-- Invoice -->
                                <td class="py-3 px-4 font-bold text-brand-primary">
                                    <span class="font-mono">#<?= e($order['invoice_number']) ?></span>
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
                                        'pending'    => 'bg-amber-100 text-amber-800 border-amber-200',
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

                                <!-- Created Date -->
                                <td class="py-3 px-4 text-slate-500 whitespace-nowrap">
                                    <?= date('d/m/Y', strtotime($order['created_at'])) ?>
                                    <span class="block text-[10px] text-slate-400"><?= date('H:i', strtotime($order['created_at'])) ?> WIB</span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Empty State -->
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <div class="w-12 h-12 mx-auto mb-3 text-slate-300">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <p class="text-sm font-semibold text-slate-600">Tidak ada riwayat transaksi pada filter ini.</p>
                                <p class="text-xs text-slate-400 mt-1">Coba ubah periode waktu atau kata kunci pencarian kamu.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Script Toggle Input Date Custom -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const filterSelect = document.querySelector('select[name="filter"]');
    const customDateDiv = document.getElementById('custom-date');

    if (filterSelect && customDateDiv) {
        filterSelect.addEventListener('change', function() {
            if (this.value === 'custom') {
                customDateDiv.classList.remove('hidden');
            } else {
                customDateDiv.classList.add('hidden');
            }
        });
    }
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>