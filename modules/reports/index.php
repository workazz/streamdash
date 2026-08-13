<?php
// modules/reports/index.php
$page_title = 'Laporan Penjualan';
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';

if (!isLoggedIn()) {
    redirect(base_url('modules/auth/login.php'));
}

// Hanya OWNER yang boleh mengakses menu laporan
if (!hasRole('OWNER')) {
    redirect(base_url('modules/dashboard/index.php'), 'Akses ditolak. Fitur laporan khusus Owner.', 'error');
}

$workspace_id = $_SESSION['workspace_id'];
$pdo = Database::getConnection();

// 1. Laporan Penjualan Bulanan (6 Bulan Terakhir)
$sqlMonthly = "SELECT DATE_FORMAT(created_at, '%Y-%m') as period, 
                      COUNT(*) as total_orders, 
                      SUM(CASE WHEN status = 'completed' THEN price ELSE 0 END) as total_revenue
               FROM orders 
               WHERE workspace_id = :workspace_id
               GROUP BY period
               ORDER BY period DESC
               LIMIT 6";
$stmt = $pdo->prepare($sqlMonthly);
$stmt->execute([':workspace_id' => $workspace_id]);
$monthlyReports = $stmt->fetchAll();

// 2. Laporan Distribusi Status Order
$sqlStatus = "SELECT status, COUNT(*) as total FROM orders WHERE workspace_id = :workspace_id GROUP BY status";
$stmt = $pdo->prepare($sqlStatus);
$stmt->execute([':workspace_id' => $workspace_id]);
$statusReports = $stmt->fetchAll();

// Hitung Total Seluruh Order untuk Kalkulasi Persentase
$grandTotalOrders = 0;
foreach ($statusReports as $st) {
    $grandTotalOrders += (int)$st['total'];
}

// Render Header & Sidebar Template
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="space-y-6">
    <!-- Header Page Banner & Quick Export -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-brand-primary/10">
        <div>
            <h1 class="text-2xl font-extrabold text-brand-primary tracking-tight">Laporan Penjualan</h1>
            <p class="text-xs text-slate-500 mt-1">Rekapitulasi pendapatan bulanan dan performa status pesanan streamer.</p>
        </div>
        <div class="flex items-center space-x-2">
            <!-- Export Excel Button -->
            <a href="<?= base_url('modules/reports/export_excel.php') ?>" class="inline-flex items-center space-x-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold px-3.5 py-2 rounded-xl transition-all shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Export Excel</span>
            </a>
            <!-- Export PDF Button -->
            <a href="<?= base_url('modules/reports/export_pdf.php') ?>" target="_blank" class="inline-flex items-center space-x-2 bg-rose-700 hover:bg-rose-800 text-white text-xs font-semibold px-3.5 py-2 rounded-xl transition-all shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak PDF</span>
            </a>
        </div>
    </div>

    <!-- Main Grid Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left: Ringkasan Bulanan (2 Kolom Layout) -->
        <div class="lg:col-span-2 card p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-5 bg-brand-primary rounded-full"></div>
                        <h3 class="text-base font-bold text-brand-primary">Ringkasan Bulanan (6 Bulan Terakhir)</h3>
                    </div>
                    <span class="text-xs font-semibold text-slate-400">Verified Revenue</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                                <th class="py-3 px-4">Periode</th>
                                <th class="py-3 px-4 text-center">Total Order</th>
                                <th class="py-3 px-4 text-right">Pendapatan Bersih</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            <?php if (count($monthlyReports) > 0): ?>
                                <?php foreach ($monthlyReports as $row): ?>
                                    <tr class="hover:bg-slate-50/60 transition-colors">
                                        <!-- Periode Tanggal -->
                                        <td class="py-3.5 px-4 font-bold text-slate-800">
                                            <div class="flex items-center space-x-2">
                                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                <span><?= date('F Y', strtotime($row['period'] . '-01')) ?></span>
                                            </div>
                                        </td>

                                        <!-- Total Order -->
                                        <td class="py-3.5 px-4 text-center">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                                                <?= number_format($row['total_orders']) ?> Order
                                            </span>
                                        </td>

                                        <!-- Pendapatan -->
                                        <td class="py-3.5 px-4 text-right font-extrabold text-brand-primary text-sm">
                                            Rp <?= number_format($row['total_revenue'], 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="py-8 text-center text-slate-400">
                                        Belum ada data rekapitulasi bulanan.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Footer Card Note -->
            <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] text-slate-400 flex items-center justify-between">
                <span>* Pendapatan hanya dihitung dari order dengan status <strong>Completed</strong>.</span>
            </div>
        </div>

        <!-- Right: Distribusi Status Order (1 Kolom Layout) -->
        <div class="card p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-5 bg-brand-primary rounded-full"></div>
                        <h3 class="text-base font-bold text-brand-primary">Distribusi Status Order</h3>
                    </div>
                    <span class="text-xs font-semibold text-slate-400">All Time</span>
                </div>

                <?php if (count($statusReports) > 0): ?>
                    <div class="space-y-3">
                        <?php foreach ($statusReports as $row): ?>
                            <?php
                            $percentage = $grandTotalOrders > 0 ? round(($row['total'] / $grandTotalOrders) * 100, 1) : 0;
                            $badgeStyle = match($row['status']) {
                                'completed'  => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                'pending'    => 'bg-amber-100 text-amber-800 border-amber-200',
                                'processing' => 'bg-sky-100 text-sky-800 border-sky-200',
                                'cancelled'  => 'bg-rose-100 text-rose-800 border-rose-200',
                                default      => 'bg-slate-100 text-slate-800 border-slate-200',
                            };
                            $progressColor = match($row['status']) {
                                'completed'  => 'bg-emerald-500',
                                'pending'    => 'bg-amber-500',
                                'processing' => 'bg-sky-500',
                                'cancelled'  => 'bg-rose-500',
                                default      => 'bg-slate-400',
                            };
                            ?>
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 space-y-2">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full font-bold border text-[10px] <?= $badgeStyle ?>">
                                        <?= ucfirst($row['status']) ?>
                                    </span>
                                    <span class="font-extrabold text-slate-800"><?= $row['total'] ?> Order <span class="font-normal text-slate-400 text-[10px]">(<?= $percentage ?>%)</span></span>
                                </div>
                                <!-- Progress Bar Visual -->
                                <div class="w-full bg-slate-200 rounded-full h-1.5 overflow-hidden">
                                    <div class="<?= $progressColor ?> h-1.5 rounded-full" style="width: <?= $percentage ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8 text-slate-400 text-xs">
                        Belum ada distribusi data status.
                    </div>
                <?php endif; ?>
            </div>

            <!-- Total Akumulasi -->
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-slate-700">
                <span>Total Akumulasi Order:</span>
                <span class="text-brand-primary text-sm font-extrabold"><?= number_format($grandTotalOrders) ?> Transaksi</span>
            </div>
        </div>

    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>