<?php
// modules/orders/edit.php
$page_title = 'Edit Order';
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

// 1. Ambil Data Order dari Database
$sqlOrder = "SELECT * FROM orders WHERE id = :id AND workspace_id = :workspace_id";
$stmt = $pdo->prepare($sqlOrder);
$stmt->execute([':id' => $id, ':workspace_id' => $workspace_id]);
$order = $stmt->fetch();

if (!$order) {
    redirect(base_url('modules/orders/index.php'), 'Order tidak ditemukan.', 'error');
}

$error = '';

// 2. Proses Update Data (Sebelum Header HTML Rendred)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Token CSRF tidak valid atau telah kadaluarsa.';
    } else {
        $mlbb_id    = trim($_POST['mlbb_id'] ?? '');
        $nickname   = trim($_POST['nickname'] ?? '');
        $service_id = $_POST['service_id'] ?? '';
        $price      = (float)($_POST['price'] ?? 0);
        $status     = $_POST['status'] ?? 'pending';

        if (empty($mlbb_id) || empty($nickname) || empty($service_id) || $price <= 0) {
            $error = 'Semua field wajib diisi dan nominal harga harus valid.';
        } elseif (!in_array($status, ['pending', 'processing', 'completed', 'cancelled'])) {
            $error = 'Status order tidak valid.';
        } else {
            $sqlUpdate = "UPDATE orders 
                          SET mlbb_id = :mlbb_id, 
                              nickname = :nickname, 
                              service_id = :service_id, 
                              price = :price, 
                              status = :status
                          WHERE id = :id AND workspace_id = :workspace_id";
            $stmt = $pdo->prepare($sqlUpdate);
            $stmt->execute([
                ':mlbb_id'      => $mlbb_id,
                ':nickname'     => $nickname,
                ':service_id'   => $service_id,
                ':price'        => $price,
                ':status'       => $status,
                ':id'           => $id,
                ':workspace_id' => $workspace_id,
            ]);

            logActivity($pdo, $workspace_id, $user_id, "Memperbarui data order #{$order['invoice_number']} ({$nickname}).");
            redirect(base_url('modules/orders/index.php'), "Order #{$order['invoice_number']} berhasil diperbarui.", 'success');
        }
    }
}

// 3. Ambil Daftar Layanan Aktif
$sqlServices = "SELECT id, name, price FROM services WHERE workspace_id = :workspace_id AND (status = 'active' OR id = :current_service_id) ORDER BY name ASC";
$stmt = $pdo->prepare($sqlServices);
$stmt->execute([
    ':workspace_id'        => $workspace_id,
    ':current_service_id' => $order['service_id']
]);
$services = $stmt->fetchAll();

// 4. Render UI Template
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header Title & Back Button -->
    <div class="flex items-center justify-between pb-2 border-b border-brand-primary/10">
        <div>
            <div class="flex items-center space-x-2">
                <h1 class="text-2xl font-extrabold text-brand-primary tracking-tight">Edit Order</h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-mono font-bold bg-brand-primary/10 text-brand-primary">
                    #<?= e($order['invoice_number']) ?>
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">Perbarui rincian akun MLBB, jenis layanan, atau status antrean order ini.</p>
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

    <!-- Form Container Card -->
    <div class="card p-6 md:p-8">
        <form method="POST" action="" class="space-y-5">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

            <!-- Input Grid (ID MLBB & Nickname) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- ID Mobile Legends -->
                <div>
                    <label for="mlbb_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        ID Mobile Legends <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 012-2h2a2 2 0 012 2v1m-4 0h4"/></svg>
                        </div>
                        <input type="text" name="mlbb_id" id="mlbb_id" value="<?= e($_POST['mlbb_id'] ?? $order['mlbb_id']) ?>" class="input-field pl-10" required>
                    </div>
                </div>

                <!-- Nickname In-Game -->
                <div>
                    <label for="nickname" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Nickname MLBB <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <input type="text" name="nickname" id="nickname" value="<?= e($_POST['nickname'] ?? $order['nickname']) ?>" class="input-field pl-10" required>
                    </div>
                </div>
            </div>

            <!-- Choose Service -->
            <div>
                <label for="service_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Jenis Layanan <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <select name="service_id" id="service_id" class="input-field pl-10 cursor-pointer" required>
                        <option value="">-- Pilih Layanan Streamer --</option>
                        <?php foreach ($services as $svc): ?>
                            <?php $selected = (($_POST['service_id'] ?? $order['service_id']) == $svc['id']) ? 'selected' : ''; ?>
                            <option value="<?= $svc['id'] ?>" data-price="<?= $svc['price'] ?>" <?= $selected ?>>
                                <?= e($svc['name']) ?> - (Rp <?= number_format($svc['price'], 0, ',', '.') ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Price & Status Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Nominal Price -->
                <div>
                    <label for="price" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Nominal Harga (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500 font-bold text-xs">
                            Rp
                        </div>
                        <input type="number" name="price" id="price" value="<?= e($_POST['price'] ?? $order['price']) ?>" step="100" min="0" class="input-field pl-10 font-bold text-slate-800" required>
                    </div>
                </div>

                <!-- Status Select -->
                <div>
                    <label for="status" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Status Order <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <?php $currentStatus = $_POST['status'] ?? $order['status']; ?>
                        <select name="status" id="status" class="input-field pl-10 cursor-pointer" required>
                            <option value="pending" <?= $currentStatus === 'pending' ? 'selected' : '' ?>>Pending (Dalam Antrean)</option>
                            <option value="processing" <?= $currentStatus === 'processing' ? 'selected' : '' ?>>Processing (Sedang Main/Dimainkan)</option>
                            <option value="completed" <?= $currentStatus === 'completed' ? 'selected' : '' ?>>Completed (Selesai)</option>
                            <option value="cancelled" <?= $currentStatus === 'cancelled' ? 'selected' : '' ?>>Cancelled (Batal)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="<?= base_url('modules/orders/index.php') ?>" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">
                    Batal
                </a>
                <button type="submit" class="btn-primary space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span>Update Order</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Auto-fill Script via JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const serviceSelect = document.getElementById('service_id');
    const priceInput = document.getElementById('price');

    if (serviceSelect && priceInput) {
        serviceSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const price = selectedOption.getAttribute('data-price');
            
            if (price) {
                priceInput.value = price;
            }
        });
    }
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>