<?php
// modules/services/index.php
$page_title = 'Master Layanan';
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';

if (!isLoggedIn()) {
    redirect(base_url('modules/auth/login.php'));
}

// Hanya OWNER yang boleh mengakses
if (!hasRole('OWNER')) {
    redirect(base_url('modules/dashboard/index.php'), 'Akses ditolak. Fitur ini khusus Owner.', 'error');
}

$workspace_id = $_SESSION['workspace_id'];
$pdo = Database::getConnection();

// Ambil semua daftar layanan milik workspace
$sql = "SELECT * FROM services WHERE workspace_id = :workspace_id ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([':workspace_id' => $workspace_id]);
$services = $stmt->fetchAll();

// Render Layout Header & Sidebar
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="space-y-6">
    <!-- Header Page Banner -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-brand-primary/10">
        <div>
            <div class="flex items-center space-x-3">
                <h1 class="text-2xl font-extrabold text-brand-primary tracking-tight">Master Layanan</h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-brand-primary/10 text-brand-primary">
                    <?= number_format(count($services)) ?> Layanan
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">Kelola daftar produk, harga jasa mabar, VIP, pilot akun MLBB, dan request album.</p>
        </div>
        <div>
            <a href="<?= base_url('modules/services/create.php') ?>" class="btn-primary inline-flex items-center space-x-2 w-full sm:w-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Layanan Baru</span>
            </a>
        </div>
    </div>

    <!-- Table Container Card -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-3 px-4">Nama Layanan</th>
                        <th class="py-3 px-4">Harga / Nominal</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Tanggal Dibuat</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <?php if (count($services) > 0): ?>
                        <?php foreach ($services as $svc): ?>
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <!-- Service Name & Icon -->
                                <td class="py-3.5 px-4 font-bold text-slate-800">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 rounded-xl bg-brand-primary/10 text-brand-primary flex items-center justify-center font-extrabold text-xs flex-shrink-0">
                                            <?= strtoupper(substr($svc['name'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <span class="text-sm block text-slate-800 font-bold"><?= e($svc['name']) ?></span>
                                        </div>
                                    </div>
                                </td>

                                <!-- Price -->
                                <td class="py-3.5 px-4 font-extrabold text-brand-primary">
                                    Rp <?= number_format($svc['price'], 0, ',', '.') ?>
                                </td>

                                <!-- Status Badge -->
                                <td class="py-3.5 px-4">
                                    <?php if ($svc['status'] === 'active'): ?>
                                        <span class="inline-flex items-center space-x-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            <span>Aktif</span>
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center space-x-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            <span>Nonaktif</span>
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- Created Date -->
                                <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                                    <?= date('d/m/Y', strtotime($svc['created_at'])) ?>
                                    <span class="block text-[10px] text-slate-400"><?= date('H:i', strtotime($svc['created_at'])) ?> WIB</span>
                                </td>

                                <!-- Action Buttons -->
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center justify-center space-x-1">
                                        <!-- Edit Button -->
                                        <a href="<?= base_url('modules/services/edit.php?id=' . $svc['id']) ?>" title="Edit Layanan" class="p-1.5 rounded-lg text-sky-700 bg-sky-50 hover:bg-sky-100 border border-sky-200 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>

                                        <!-- Delete Button -->
                                        <a href="<?= base_url('modules/services/delete.php?id=' . $svc['id']) ?>" title="Hapus Layanan" onclick="return confirm('Apakah Anda yakin ingin menghapus layanan \'<?= e($svc['name']) ?>\'?')" class="p-1.5 rounded-lg text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Empty State -->
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                <div class="w-12 h-12 mx-auto mb-3 text-slate-300">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                </div>
                                <p class="text-sm font-semibold text-slate-600">Belum ada master layanan.</p>
                                <p class="text-xs text-slate-400 mt-1">Tambahkan produk seperti Mabar VIP, Pilot MLBB, atau Komen Album.</p>
                                <a href="<?= base_url('modules/services/create.php') ?>" class="inline-flex items-center space-x-1.5 text-xs font-bold text-brand-primary hover:underline mt-3">
                                    <span>+ Tambah Layanan Sekarang</span>
                                </a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>