<?php
// modules/moderators/index.php
$page_title = 'Daftar Moderator';
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';

if (!isLoggedIn()) {
    redirect(base_url('modules/auth/login.php'));
}

// Hanya OWNER yang boleh mengakses manajemen moderator
if (!hasRole('OWNER')) {
    redirect(base_url('modules/dashboard/index.php'), 'Akses ditolak. Fitur ini khusus Owner.', 'error');
}

$workspace_id = $_SESSION['workspace_id'];
$pdo = Database::getConnection();

// Ambil seluruh data akun moderator pada workspace ini
$sql = "SELECT id, name, username, email, role, created_at 
        FROM users 
        WHERE workspace_id = :workspace_id AND role = 'MODERATOR' 
        ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([':workspace_id' => $workspace_id]);
$moderators = $stmt->fetchAll();

// Render Layout Header & Sidebar Template
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="space-y-6">
    <!-- Header Page Banner -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-brand-primary/10">
        <div>
            <div class="flex items-center space-x-3">
                <h1 class="text-2xl font-extrabold text-brand-primary tracking-tight">Daftar Moderator</h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-brand-primary/10 text-brand-primary">
                    <?= number_format(count($moderators)) ?> Akun
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">Kelola hak akses kru, admin, dan moderator tim live streaming kamu.</p>
        </div>
        <div>
            <a href="<?= base_url('modules/moderators/create.php') ?>" class="btn-primary inline-flex items-center space-x-2 w-full sm:w-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Moderator</span>
            </a>
        </div>
    </div>

    <!-- Table Container Card -->
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-3 px-4">Moderator</th>
                        <th class="py-3 px-4">Username</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4">Tanggal Dibuat</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    <?php if (count($moderators) > 0): ?>
                        <?php foreach ($moderators as $mod): ?>
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <!-- Moderator Name & Avatar -->
                                <td class="py-3.5 px-4 font-bold text-slate-800">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 rounded-xl bg-brand-primary/10 text-brand-primary flex items-center justify-center font-extrabold text-xs flex-shrink-0">
                                            <?= strtoupper(substr($mod['name'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <span class="text-sm block text-slate-800 font-bold"><?= e($mod['name']) ?></span>
                                            <span class="inline-block px-2 py-0.5 text-[10px] font-semibold text-sky-700 bg-sky-50 border border-sky-200 rounded-md">Moderator</span>
                                        </div>
                                    </div>
                                </td>

                                <!-- Username -->
                                <td class="py-3.5 px-4 font-mono font-medium text-slate-700">
                                    @<?= e($mod['username']) ?>
                                </td>

                                <!-- Email -->
                                <td class="py-3.5 px-4 text-slate-600">
                                    <?= e($mod['email'] ?? '-') ?>
                                </td>

                                <!-- Created Date -->
                                <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                                    <?= date('d/m/Y', strtotime($mod['created_at'])) ?>
                                    <span class="block text-[10px] text-slate-400"><?= date('H:i', strtotime($mod['created_at'])) ?> WIB</span>
                                </td>

                                <!-- Action Buttons -->
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center justify-center space-x-1">
                                        <!-- Edit Button -->
                                        <a href="<?= base_url('modules/moderators/edit.php?id=' . $mod['id']) ?>" title="Edit Moderator" class="p-1.5 rounded-lg text-sky-700 bg-sky-50 hover:bg-sky-100 border border-sky-200 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>

                                        <!-- Reset Password Button -->
                                        <a href="<?= base_url('modules/moderators/reset_pass.php?id=' . $mod['id']) ?>" title="Reset Password" class="p-1.5 rounded-lg text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 0121 9z"/></svg>
                                        </a>

                                        <!-- Delete Button -->
                                        <a href="<?= base_url('modules/moderators/delete.php?id=' . $mod['id']) ?>" title="Hapus Moderator" onclick="return confirm('Apakah Anda yakin ingin menghapus moderator \'<?= e($mod['name']) ?>\'?')" class="p-1.5 rounded-lg text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition-colors">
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
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                </div>
                                <p class="text-sm font-semibold text-slate-600">Belum ada moderator terdaftar.</p>
                                <p class="text-xs text-slate-400 mt-1">Tambahkan tim kru untuk membantu mengelola antrean live stream.</p>
                                <a href="<?= base_url('modules/moderators/create.php') ?>" class="inline-flex items-center space-x-1.5 text-xs font-bold text-brand-primary hover:underline mt-3">
                                    <span>+ Tambah Moderator Sekarang</span>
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