<?php
// modules/settings/index.php
$page_title = 'Pengaturan Workspace';
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';

if (!isLoggedIn()) {
    redirect(base_url('modules/auth/login.php'));
}

// Hanya OWNER yang boleh mengubah pengaturan workspace
if (!hasRole('OWNER')) {
    redirect(base_url('modules/dashboard/index.php'), 'Akses ditolak. Fitur pengaturan khusus Owner.', 'error');
}

$workspace_id = $_SESSION['workspace_id'];
$user_id = $_SESSION['user_id'];
$pdo = Database::getConnection();

$error = '';
$success = '';

// Ambil data workspace saat ini
$sqlWs = "SELECT * FROM workspaces WHERE id = :id";
$stmt = $pdo->prepare($sqlWs);
$stmt->execute([':id' => $workspace_id]);
$workspace = $stmt->fetch();

// 1. Eksekusi Form Submission (Sebelum HTML Rendered)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Token CSRF tidak valid atau telah kadaluarsa.';
    } else {
        $theme = $_POST['theme'] ?? 'light';
        $logo  = $workspace['logo'];

        // Upload Logo Baru
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../assets/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp', 'svg'];

            if (!in_array($ext, $allowed)) {
                $error = 'Format logo tidak valid. Harap gunakan file gambar (JPG, PNG, WEBP, atau SVG).';
            } else {
                $filename = 'workspace_' . $workspace_id . '_' . time() . '.' . $ext;
                $destination = $uploadDir . $filename;

                if (move_uploaded_file($_FILES['logo']['tmp_name'], $destination)) {
                    // Hapus file logo lama jika ada
                    if ($logo && file_exists($uploadDir . $logo)) {
                        @unlink($uploadDir . $logo);
                    }
                    $logo = $filename;
                } else {
                    $error = 'Gagal mengunggah gambar logo.';
                }
            }
        }

        if (empty($error)) {
            $sqlUpdate = "UPDATE workspaces SET theme = :theme, logo = :logo WHERE id = :id";
            $stmt = $pdo->prepare($sqlUpdate);
            $stmt->execute([
                ':theme' => $theme,
                ':logo'  => $logo,
                ':id'    => $workspace_id,
            ]);

            // Update data session
            $_SESSION['workspace_theme'] = $theme;
            $_SESSION['workspace_logo']  = $logo;

            logActivity($pdo, $workspace_id, $user_id, "Memperbarui pengaturan workspace.");
            $success = 'Pengaturan workspace berhasil diperbarui.';

            // Refresh variabel lokal
            $workspace['theme'] = $theme;
            $workspace['logo']  = $logo;
        }
    }
}

// 2. Render Layout Header & Sidebar Template
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="max-w-xl mx-auto space-y-6">
    <!-- Header Page Banner -->
    <div class="flex items-center justify-between pb-2 border-b border-brand-primary/10">
        <div>
            <h1 class="text-2xl font-extrabold text-brand-primary tracking-tight">Pengaturan Workspace</h1>
            <p class="text-xs text-slate-500 mt-1">Sesuaikan identitas merek, logo visual, dan tema aplikasi StreamDash kamu.</p>
        </div>
    </div>

    <!-- Alert Error Banner -->
    <?php if (!empty($error)): ?>
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center space-x-3 text-xs font-medium">
            <svg class="w-5 h-5 text-rose-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
            <span><?= e($error) ?></span>
        </div>
    <?php endif; ?>

    <!-- Alert Success Banner -->
    <?php if (!empty($success)): ?>
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center space-x-3 text-xs font-medium">
            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM16.707 7.293a1 1 0 00-1.414 0L9 12.586 6.707 10.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l7-7a1 1 0 000-1.414z" clip-rule="evenodd"/></svg>
            <span><?= e($success) ?></span>
        </div>
    <?php endif; ?>

    <!-- Workspace Preview Card -->
    <div class="card p-5 bg-gradient-to-r from-brand-primary/5 via-slate-50 to-white border border-slate-200">
        <div class="flex items-center space-x-4">
            <div class="w-14 h-14 rounded-2xl bg-white border border-slate-200 p-2 flex items-center justify-center shadow-sm flex-shrink-0">
                <?php if (!empty($workspace['logo']) && file_exists(__DIR__ . '/../../assets/uploads/' . $workspace['logo'])): ?>
                    <img src="<?= base_url('assets/uploads/' . e($workspace['logo'])) ?>" alt="Logo Workspace" class="max-h-full max-w-full object-contain rounded-lg">
                <?php else: ?>
                    <div class="w-full h-full bg-brand-primary/10 text-brand-primary font-black flex items-center justify-center rounded-lg text-lg">
                        <?= strtoupper(substr($workspace['name'], 0, 2)) ?>
                    </div>
                <?php endif; ?>
            </div>
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Workspace Aktif</span>
                <h3 class="text-base font-extrabold text-slate-800 mt-0.5"><?= e($workspace['name']) ?></h3>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-brand-primary/10 text-brand-primary mt-1">
                    Tema: <?= ucfirst(e($workspace['theme'])) ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Form Container Card -->
    <div class="card p-6 md:p-8">
        <form method="POST" action="" enctype="multipart/form-data" class="space-y-5">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

            <!-- Nama Workspace (Readonly) -->
            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Nama Workspace <span class="text-slate-400 font-normal">(Sistem)</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <input type="text" name="name" id="name" value="<?= e($workspace['name']) ?>" class="input-field pl-10 bg-slate-100 text-slate-500 cursor-not-allowed font-bold" readonly>
                </div>
            </div>

            <!-- Pilihan Tema -->
            <div>
                <label for="theme" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Tema Tampilan <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                    </div>
                    <select name="theme" id="theme" class="input-field pl-10 cursor-pointer font-medium" required>
                        <option value="light" <?= $workspace['theme'] === 'light' ? 'selected' : '' ?>>Light Theme (Cerah & Bersih)</option>
                        <option value="dark" <?= $workspace['theme'] === 'dark' ? 'selected' : '' ?>>Dark Theme (Mode Gelap)</option>
                    </select>
                </div>
            </div>

            <!-- Upload Logo Gambar -->
            <div>
                <label for="logo" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Logo Workspace <span class="text-slate-400 font-normal">(Gambar PNG/JPG/WEBP/SVG)</span>
                </label>
                
                <div class="p-4 rounded-xl border-2 border-dashed border-slate-200 hover:border-brand-primary/50 transition-colors bg-slate-50/50 space-y-3">
                    <?php if (!empty($workspace['logo']) && file_exists(__DIR__ . '/../../assets/uploads/' . $workspace['logo'])): ?>
                        <div class="flex items-center space-x-3 p-2 bg-white rounded-lg border border-slate-200">
                            <img src="<?= base_url('assets/uploads/' . e($workspace['logo'])) ?>" alt="Pratinjau Logo" class="w-12 h-12 object-contain rounded">
                            <div class="text-xs">
                                <span class="font-bold text-slate-700 block">Logo Saat Ini</span>
                                <span class="text-[10px] text-slate-400 font-mono"><?= e($workspace['logo']) ?></span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <input type="file" name="logo" id="logo" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-brand-primary/10 file:text-brand-primary hover:file:bg-brand-primary/20 cursor-pointer">
                    <p class="text-[11px] text-slate-400">Rekomendasi rasio persegi 1:1 atau maksimal 500x500 piksel dengan latar transparan.</p>
                </div>
            </div>

            <!-- Action Submit Button -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="<?= base_url('modules/dashboard/index.php') ?>" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">
                    Batal
                </a>
                <button type="submit" class="btn-primary space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Simpan Pengaturan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>