<?php
// modules/orders/create.php
$page_title = 'Tambah Order Baru';
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';

if (!isLoggedIn()) {
    redirect(base_url('modules/auth/login.php'));
}

$workspace_id = $_SESSION['workspace_id'];
$user_id = $_SESSION['user_id'];
$pdo = Database::getConnection();

$error = '';

// 1. Proses Form Submission (Dijalankan sebelum output HTML)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Token CSRF tidak valid atau telah kadaluarsa.';
    } else {
        $mlbb_id    = trim($_POST['mlbb_id'] ?? '');
        $nickname   = trim($_POST['nickname'] ?? '');
        $service_id = $_POST['service_id'] ?? '';
        $price      = (float)($_POST['price'] ?? 0);

        if (empty($mlbb_id) || empty($nickname) || empty($service_id) || $price <= 0) {
            $error = 'Semua field wajib diisi dan nominal harga harus valid (lebih dari 0).';
        } else {
            // Generate Nomor Invoice: INV-YYYYMMDD-XXXX
            $date = date('Ymd');
            $sqlLast = "SELECT invoice_number FROM orders WHERE workspace_id = :workspace_id AND invoice_number LIKE :prefix ORDER BY id DESC LIMIT 1";
            $stmt = $pdo->prepare($sqlLast);
            $stmt->execute([':workspace_id' => $workspace_id, ':prefix' => "INV-{$date}-%"]);
            $last = $stmt->fetch();

            if ($last) {
                $lastNum = (int)substr($last['invoice_number'], -4);
                $newNum  = str_pad($lastNum + 1, 4, '0', STR_PAD_LEFT);
            } else {
                $newNum = '0001';
            }
            $invoice_number = "INV-{$date}-{$newNum}";

            // Insert Data Order Baru
            $sqlInsert = "INSERT INTO orders (workspace_id, invoice_number, mlbb_id, nickname, service_id, price, status, created_by_user_id)
                          VALUES (:workspace_id, :invoice_number, :mlbb_id, :nickname, :service_id, :price, 'pending', :user_id)";
            $stmt = $pdo->prepare($sqlInsert);
            $stmt->execute([
                ':workspace_id'   => $workspace_id,
                ':invoice_number' => $invoice_number,
                ':mlbb_id'        => $mlbb_id,
                ':nickname'       => $nickname,
                ':service_id'     => $service_id,
                ':price'          => $price,
                ':user_id'        => $user_id,
            ]);

            // Catat Aktivitas di Log
            logActivity($pdo, $workspace_id, $user_id, "Membuat order #{$invoice_number} ({$nickname}).");

            // Redirect dengan Pesan Flash Success
            redirect(base_url('modules/orders/index.php'), "Order #{$invoice_number} berhasil ditambahkan ke antrean!", 'success');
        }
    }
}

// 2. Ambil Daftar Layanan Aktif untuk Dropdown
$sqlServices = "SELECT id, name, price FROM services WHERE workspace_id = :workspace_id AND status = 'active' ORDER BY name ASC";
$stmt = $pdo->prepare($sqlServices);
$stmt->execute([':workspace_id' => $workspace_id]);
$services = $stmt->fetchAll();

// 3. Render Template UI
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header Title & Back Button -->
    <div class="flex items-center justify-between pb-2 border-b border-brand-primary/10">
        <div>
            <h1 class="text-2xl font-extrabold text-brand-primary tracking-tight">Tambah Order Baru</h1>
            <p class="text-xs text-slate-500 mt-1">Input data mabar, pilot, atau pesanan penonton ke sistem antrean.</p>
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
                        <input type="text" name="mlbb_id" id="mlbb_id" placeholder="Contoh: 12345678 (2025)" value="<?= e($_POST['mlbb_id'] ?? '') ?>" class="input-field pl-10" required>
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
                        <input type="text" name="nickname" id="nickname" placeholder="Nickname akun MLBB" value="<?= e($_POST['nickname'] ?? '') ?>" class="input-field pl-10" required>
                    </div>
                </div>
            </div>

            <!-- Pilih Layanan Dropdown -->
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
                            <option value="<?= $svc['id'] ?>" data-price="<?= $svc['price'] ?>" <?= (($_POST['service_id'] ?? '') == $svc['id']) ? 'selected' : '' ?>>
                                <?= e($svc['name']) ?> - (Rp <?= number_format($svc['price'], 0, ',', '.') ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php if (count($services) === 0): ?>
                    <p class="text-[11px] text-amber-700 mt-1">Belum ada layanan aktif. Silakan tambahkan di menu <a href="<?= base_url('modules/services/index.php') ?>" class="underline font-bold">Services</a>.</p>
                <?php endif; ?>
            </div>

            <!-- Nominal Harga -->
            <div>
                <label for="price" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Nominal Harga (Rp) <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500 font-bold text-xs">
                        Rp
                    </div>
                    <input type="number" name="price" id="price" placeholder="0" value="<?= e($_POST['price'] ?? '') ?>" step="100" min="0" class="input-field pl-10 font-bold text-slate-800" required>
                </div>
                <p class="text-[11px] text-slate-400 mt-1">Harga akan terisi otomatis sesuai pilihan layanan, tetapi dapat kamu sesuaikan secara manual.</p>
            </div>

            <!-- Action Buttons -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="<?= base_url('modules/orders/index.php') ?>" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">
                    Batal
                </a>
                <button type="submit" class="btn-primary space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Simpan Order</span>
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
            } else {
                priceInput.value = '';
            }
        });
    }
});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>