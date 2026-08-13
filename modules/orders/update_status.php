<?php
// modules/orders/update_status.php
$page_title = 'Ubah Status Order';
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';

if (!isLoggedIn()) {
    redirect(base_url('modules/auth/login.php'));
}

$workspace_id = $_SESSION['workspace_id'];
$user_id = $_SESSION['user_id'];
$pdo = Database::getConnection();

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    redirect(base_url('modules/orders/index.php'), 'ID order tidak valid.', 'error');
}

// 1. Ambil Data Detail Order
$sqlOrder = "SELECT o.*, s.name as service_name 
             FROM orders o 
             LEFT JOIN services s ON o.service_id = s.id 
             WHERE o.id = :id AND o.workspace_id = :workspace_id";
$stmt = $pdo->prepare($sqlOrder);
$stmt->execute([':id' => $id, ':workspace_id' => $workspace_id]);
$order = $stmt->fetch();

if (!$order) {
    redirect(base_url('modules/orders/index.php'), 'Order tidak ditemukan.', 'error');
}

$error = '';

// 2. Eksekusi Perubahan Status (Sebelum HTML Rendered)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Token CSRF tidak valid atau telah kadaluarsa.';
    } else {
        $status = $_POST['status'] ?? '';
        if (!in_array($status, ['pending', 'processing', 'completed', 'cancelled'])) {
            $error = 'Status order tidak valid.';
        } else {
            $sqlUpdate = "UPDATE orders SET status = :status WHERE id = :id AND workspace_id = :workspace_id";
            $stmt = $pdo->prepare($sqlUpdate);
            $stmt->execute([':status' => $status, ':id' => $id, ':workspace_id' => $workspace_id]);

            logActivity($pdo, $workspace_id, $user_id, "Mengubah status order #{$order['invoice_number']} menjadi {$status}.");
            redirect(base_url('modules/orders/index.php'), "Status order #{$order['invoice_number']} berhasil diubah menjadi " . ucfirst($status) . ".", 'success');
        }
    }
}

// 3. Render Header & Sidebar Template
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="max-w-xl mx-auto space-y-6">
    <!-- Header Title & Back Link -->
    <div class="flex items-center justify-between pb-2 border-b border-brand-primary/10">
        <div>
            <div class="flex items-center space-x-2">
                <h1 class="text-2xl font-extrabold text-brand-primary tracking-tight">Ubah Status Order</h1>
            </div>
            <p class="text-xs text-slate-500 mt-1">Perbarui progres pengerjaan mabar, pilot, atau request viewer.</p>
        </div>
        <a href="<?= base_url('modules/orders/index.php') ?>" class="inline-flex items-center space-x-1.5 px-3 py-2 text-xs font-semibold text-slate-600 hover:text-slate-900 bg-white hover:bg-slate-100 rounded-xl border border-slate-200 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali</span>
        </a>
    </div>

    <!-- Alert Error Banner -->
    <?php if (!empty($error)): ?>
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center space-x-3 text-xs font-medium">
            <svg class="w-5 h-5 text-rose-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
            <span><?= e($error) ?></span>
        </div>
    <?php endif; ?>

    <!-- Summary Info Card -->
    <div class="card p-5 bg-slate-50/60 border border-slate-200/80">
        <div class="flex items-start justify-between">
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block">Invoice</span>
                <span class="text-base font-extrabold text-brand-primary font-mono mt-0.5 block">#<?= e($order['invoice_number']) ?></span>
            </div>
            <?php
            $currentBadge = match($order['status']) {
                'completed'  => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                'pending'    => 'bg-amber-100 text-amber-800 border-amber-200 animate-pulse',
                'processing' => 'bg-sky-100 text-sky-800 border-sky-200',
                'cancelled'  => 'bg-rose-100 text-rose-800 border-rose-200',
                default      => 'bg-slate-100 text-slate-800 border-slate-200',
            };
            ?>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border <?= $currentBadge ?>">
                <?= ucfirst($order['status']) ?>
            </span>
        </div>

        <div class="grid grid-cols-2 gap-4 mt-4 pt-4 border-t border-slate-200/60 text-xs">
            <div>
                <span class="text-slate-400 block">Nickname MLBB:</span>
                <span class="font-bold text-slate-800 text-sm"><?= e($order['nickname']) ?></span>
                <span class="text-[11px] font-mono text-slate-400 block">ID: <?= e($order['mlbb_id']) ?></span>
            </div>
            <div>
                <span class="text-slate-400 block">Layanan:</span>
                <span class="font-bold text-slate-800"><?= e($order['service_name'] ?? 'Custom Service') ?></span>
                <span class="text-[11px] font-semibold text-brand-primary block">Rp <?= number_format($order['price'], 0, ',', '.') ?></span>
            </div>
        </div>
    </div>

    <!-- Update Form Card -->
    <div class="card p-6 md:p-8">
        <form method="POST" action="" class="space-y-5">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

            <div>
                <label for="status" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Pilih Status Baru <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <?php $selectedStatus = $_POST['status'] ?? $order['status']; ?>
                    <select name="status" id="status" class="input-field pl-10 cursor-pointer font-medium" required>
                        <option value="pending" <?= $selectedStatus === 'pending' ? 'selected' : '' ?>>Pending (Masuk Antrean)</option>
                        <option value="processing" <?= $selectedStatus === 'processing' ? 'selected' : '' ?>>Processing (Sedang Dimainkan/Mabar)</option>
                        <option value="completed" <?= $selectedStatus === 'completed' ? 'selected' : '' ?>>Completed (Selesai)</option>
                        <option value="cancelled" <?= $selectedStatus === 'cancelled' ? 'selected' : '' ?>>Cancelled (Dibatalkan)</option>
                    </select>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="<?= base_url('modules/orders/index.php') ?>" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">
                    Batal
                </a>
                <button type="submit" class="btn-primary space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>