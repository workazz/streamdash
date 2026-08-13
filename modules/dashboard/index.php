<?php
// modules/dashboard/index.php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';

// Cek login
if (!isLoggedIn()) {
    redirect(base_url('modules/auth/login.php'));
}

$workspace_id = $_SESSION['workspace_id'];
$pdo = Database::getConnection();

// 1. Statistik Hari Ini (gunakan CURDATE() langsung)
$sqlToday = "SELECT 
                COUNT(*) as total_orders,
                SUM(CASE WHEN status = 'completed' THEN price ELSE 0 END) as total_revenue
             FROM orders 
             WHERE workspace_id = :workspace_id AND DATE(created_at) = CURDATE()";
$stmt = $pdo->prepare($sqlToday);
$stmt->execute([':workspace_id' => $workspace_id]);
$todayStats = $stmt->fetch();

// 2. Statistik Bulan Ini
$month = date('Y-m');
$sqlMonth = "SELECT 
                COUNT(*) as total_orders,
                SUM(CASE WHEN status = 'completed' THEN price ELSE 0 END) as total_revenue
             FROM orders 
             WHERE workspace_id = :workspace_id AND DATE_FORMAT(created_at, '%Y-%m') = :month";
$stmt = $pdo->prepare($sqlMonth);
$stmt->execute([':workspace_id' => $workspace_id, ':month' => $month]);
$monthStats = $stmt->fetch();

// 3. Layanan Terlaris (Top 5 Completed)
$sqlTopServices = "SELECT s.name, COUNT(o.id) as total_orders, SUM(o.price) as total_revenue
                   FROM orders o
                   JOIN services s ON o.service_id = s.id
                   WHERE o.workspace_id = :workspace_id AND o.status = 'completed'
                   GROUP BY o.service_id
                   ORDER BY total_orders DESC
                   LIMIT 5";
$stmt = $pdo->prepare($sqlTopServices);
$stmt->execute([':workspace_id' => $workspace_id]);
$topServices = $stmt->fetchAll();

// 4. Order Terbaru (5 Transaksi Terakhir)
$sqlRecent = "SELECT o.*, u.name as creator_name, s.name as service_name
              FROM orders o
              LEFT JOIN users u ON o.created_by_user_id = u.id
              LEFT JOIN services s ON o.service_id = s.id
              WHERE o.workspace_id = :workspace_id
              ORDER BY o.created_at DESC
              LIMIT 5";
$stmt = $pdo->prepare($sqlRecent);
$stmt->execute([':workspace_id' => $workspace_id]);
$recentOrders = $stmt->fetchAll();

// ============================================================
// DEBUG: Cek apakah ada data hari ini (hapus setelah yakin)
// ============================================================
// $check = $pdo->query("SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE()")->fetchColumn();
// error_log("Jumlah order hari ini: " . $check);
// ============================================================

// Setelah semua logika, include header dan sidebar
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="space-y-8">
    <!-- Header Page Banner -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-2 border-b border-brand-primary/10">
        <div>
            <h1 class="text-2xl font-extrabold text-brand-primary tracking-tight">Dashboard Overview</h1>
            <p class="text-xs text-slate-500 mt-1">Pantau performa transaksi, antrean, dan layanan streamer secara real-time.</p>
        </div>
        <div>
            <a href="<?= base_url('modules/orders/create.php') ?>" class="btn-primary inline-flex items-center space-x-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Order Baru</span>
            </a>
        </div>
    </div>

    <!-- Statistik Cards (Grid 4 Kolom) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5">
        <!-- Card 1: Order Hari Ini -->
        <div class="card p-5 relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Order Hari Ini</span>
                    <h3 class="text-2xl font-extrabold text-brand-primary mt-1"><?= number_format($todayStats['total_orders'] ?? 0) ?></h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-100/60 text-emerald-800 flex items-center justify-center">
                     <dotlottie-wc
  src="https://lottie.host/b697a07d-9c41-4108-a95f-caa88d4d0fc3/AxEGAb4YHR.json"
  style="width: 300px;height: 300px"
  autoplay
  loop
></dotlottie-wc>
                </div>
            </div>
            <div class="mt-4 flex items-center text-[11px] text-slate-500">
                <span class="font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200/50">Hari ini</span>
                <span class="ml-2">Status pending & selesai</span>
            </div>
        </div>

        <!-- Card 2: Pendapatan Hari Ini -->
        <div class="card p-5 relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Omzet Hari Ini</span>
                    <h3 class="text-2xl font-extrabold text-brand-primary mt-1">Rp <?= number_format($todayStats['total_revenue'] ?? 0, 0, ',', '.') ?></h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-teal-100/60 text-teal-800 flex items-center justify-center">
                    <dotlottie-wc
  src="https://lottie.host/f6a07039-c6d3-47bc-9cba-3f2d1bd6d0bd/e9mD6pHYEO.json"
  style="width: 300px;height: 300px"
  autoplay
  loop
></dotlottie-wc>
                </div>
            </div>
            <div class="mt-4 flex items-center text-[11px] text-slate-500">
                <span class="font-medium text-teal-700 bg-teal-50 px-2 py-0.5 rounded-md border border-teal-200/50">Verified</span>
                <span class="ml-2">Khusus order selesai</span>
            </div>
        </div>

        <!-- Card 3: Total Order Bulan Ini -->
        <div class="card p-5 relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Order Bulan Ini</span>
                    <h3 class="text-2xl font-extrabold text-brand-primary mt-1"><?= number_format($monthStats['total_orders'] ?? 0) ?></h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-amber-100/60 text-amber-800 flex items-center justify-center">
                  <dotlottie-wc
  src="https://lottie.host/e46a879e-55dd-4478-a173-cd3c00342a03/j4JMfBmxss.json"
  style="width: 300px;height: 300px"
  autoplay
  loop
></dotlottie-wc>
                </div>
            </div>
            <div class="mt-4 flex items-center text-[11px] text-slate-500">
                <span class="font-medium text-amber-700 bg-amber-50 px-2 py-0.5 rounded-md border border-amber-200/50">Periode</span>
                <span class="ml-2"><?= date('F Y') ?></span>
            </div>
        </div>

        <!-- Card 4: Pendapatan Bulan Ini -->
        <div class="card p-5 relative overflow-hidden">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Omzet Bulan Ini</span>
                    <h3 class="text-2xl font-extrabold text-brand-primary mt-1">Rp <?= number_format($monthStats['total_revenue'] ?? 0, 0, ',', '.') ?></h3>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-indigo-100/60 text-indigo-800 flex items-center justify-center">
                    <dotlottie-wc
  src="https://lottie.host/79675622-b932-41b1-b718-757a680c9b43/966yJpIHAt.json"
  style="width: 300px;height: 300px"
  autoplay
  loop
></dotlottie-wc>
                </div>
            </div>
            <div class="mt-4 flex items-center text-[11px] text-slate-500">
                <span class="font-medium text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded-md border border-indigo-200/50">Total</span>
                <span class="ml-2">Akumulasi omzet bersih</span>
            </div>
        </div>
    </div>

    <!-- Section Layanan Terlaris & Recent Orders -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Layanan Terlaris Card -->
        <div class="card p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-5 bg-brand-primary rounded-full"></div>
                        <h3 class="text-base font-bold text-brand-primary">Layanan Terlaris</h3>
                    </div>
                    <span class="text-xs font-semibold text-slate-400">Top 5 Popular</span>
                </div>

                <?php if (count($topServices) > 0): ?>
                    <div class="space-y-3">
                        <?php foreach ($topServices as $index => $service): ?>
                            <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-emerald-50/50 transition-colors border border-slate-100">
                                <div class="flex items-center space-x-3">
                                    <span class="w-7 h-7 rounded-lg flex items-center justify-center font-extrabold text-xs 
                                        <?= $index === 0 ? 'bg-amber-400 text-slate-900 shadow-sm' : ($index === 1 ? 'bg-slate-300 text-slate-800' : ($index === 2 ? 'bg-amber-700 text-white' : 'bg-slate-200 text-slate-600')) ?>">
                                        <?= $index + 1 ?>
                                    </span>
                                    <div>
                                        <h4 class="text-sm font-bold text-slate-800"><?= e($service['name']) ?></h4>
                                        <p class="text-[11px] text-slate-500">Total Nilai: Rp <?= number_format($service['total_revenue'], 0, ',', '.') ?></p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-brand-primary/10 text-brand-primary">
                                        <?= $service['total_orders'] ?> Order
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-10 text-slate-400">
                        <svg class="w-12 h-12 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                        <p class="text-sm font-medium">Belum ada data transaksi yang selesai.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="mt-4 pt-3 border-t border-slate-100 text-right">
                <a href="<?= base_url('modules/services/index.php') ?>" class="text-xs font-bold text-brand-primary hover:underline inline-flex items-center gap-1">
                    <span>Kelola Master Layanan</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        <div class="card p-5 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-5 bg-brand-primary rounded-full"></div>
                        <h3 class="text-base font-bold text-brand-primary">Order Terbaru</h3>
                    </div>
                    <span class="text-xs font-semibold text-slate-400">5 Transaksi Terakhir</span>
                </div>

                <?php if (count($recentOrders) > 0): ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="text-slate-400 font-semibold uppercase tracking-wider border-b border-slate-100">
                                    <th class="pb-2">Invoice</th>
                                    <th class="pb-2">Nickname / Service</th>
                                    <th class="pb-2 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php foreach ($recentOrders as $order): ?>
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="py-2.5 font-bold text-slate-800">
                                            <?= e($order['invoice_number']) ?>
                                            <span class="block text-[10px] font-normal text-slate-400"><?= date('H:i d/m', strtotime($order['created_at'])) ?></span>
                                        </td>
                                        <td class="py-2.5">
                                            <span class="font-semibold text-slate-800 block"><?= e($order['nickname']) ?></span>
                                            <span class="text-[11px] text-slate-500"><?= e($order['service_name'] ?? 'Layanan Custom') ?></span>
                                        </td>
                                        <td class="py-2.5 text-right">
                                            <?php
                                            $statusClasses = match($order['status']) {
                                                'completed'  => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                                'pending'    => 'bg-amber-100 text-amber-800 border-amber-200 animate-pulse',
                                                'processing' => 'bg-sky-100 text-sky-800 border-sky-200',
                                                'cancelled'  => 'bg-rose-100 text-rose-800 border-rose-200',
                                                default      => 'bg-slate-100 text-slate-800 border-slate-200',
                                            };
                                            ?>
                                            <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold border <?= $statusClasses ?>">
                                                <?= ucfirst($order['status']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-10 text-slate-400">
                        <svg class="w-12 h-12 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        <p class="text-sm font-medium">Belum ada order masuk.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 text-right">
                <a href="<?= base_url('modules/orders/index.php') ?>" class="text-xs font-bold text-brand-primary hover:underline inline-flex items-center gap-1">
                    <span>Lihat Semua Order</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

    </div>
</div>
<script
  src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.9.4/dist/dotlottie-wc.js"
  type="module"
></script>


<?php require_once __DIR__ . '/../../includes/footer.php'; ?>