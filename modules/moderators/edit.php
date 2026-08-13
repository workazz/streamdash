<?php
// modules/moderators/edit.php
$page_title = 'Edit Moderator';
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';

if (!isLoggedIn()) {
    redirect(base_url('modules/auth/login.php'));
}

// Hanya OWNER yang boleh mengedit moderator
if (!hasRole('OWNER')) {
    redirect(base_url('modules/dashboard/index.php'), 'Akses ditolak. Fitur ini khusus Owner.', 'error');
}

$workspace_id = $_SESSION['workspace_id'];
$user_id = $_SESSION['user_id'];
$pdo = Database::getConnection();

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    redirect(base_url('modules/moderators/index.php'), 'ID moderator tidak valid.', 'error');
}

// 1. Ambil Data Detail Moderator
$sql = "SELECT * FROM users WHERE id = :id AND workspace_id = :workspace_id AND role = 'MODERATOR'";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id, ':workspace_id' => $workspace_id]);
$mod = $stmt->fetch();

if (!$mod) {
    redirect(base_url('modules/moderators/index.php'), 'Moderator tidak ditemukan.', 'error');
}

$error = '';

// 2. Eksekusi Form Submission (Sebelum HTML Rendered)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Token CSRF tidak valid atau telah kadaluarsa.';
    } else {
        $name     = trim($_POST['name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');

        if (empty($name) || empty($username)) {
            $error = 'Nama lengkap dan username wajib diisi.';
        } else {
            // Cek username unik kecuali dirinya sendiri
            $check = $pdo->prepare("SELECT id FROM users WHERE username = :username AND id != :id");
            $check->execute([':username' => $username, ':id' => $id]);
            
            if ($check->fetch()) {
                $error = 'Username sudah digunakan oleh pengguna lain.';
            } else {
                $sqlUpdate = "UPDATE users 
                              SET name = :name, 
                                  username = :username, 
                                  email = :email 
                              WHERE id = :id AND workspace_id = :workspace_id AND role = 'MODERATOR'";
                $stmt = $pdo->prepare($sqlUpdate);
                $stmt->execute([
                    ':name'         => $name,
                    ':username'     => $username,
                    ':email'        => $email ?: null,
                    ':id'           => $id,
                    ':workspace_id' => $workspace_id,
                ]);

                logActivity($pdo, $workspace_id, $user_id, "Memperbarui profil moderator '@{$mod['username']}'.");
                redirect(base_url('modules/moderators/index.php'), "Data moderator '@{$username}' berhasil diperbarui.", 'success');
            }
        }
    }
}

// 3. Render Header & Sidebar Template
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="max-w-xl mx-auto space-y-6">
    <!-- Header Title & Back Button -->
    <div class="flex items-center justify-between pb-2 border-b border-brand-primary/10">
        <div>
            <div class="flex items-center space-x-2">
                <h1 class="text-2xl font-extrabold text-brand-primary tracking-tight">Edit Moderator</h1>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-mono font-bold bg-sky-100 text-sky-800 border border-sky-200">
                    @<?= e($mod['username']) ?>
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">Perbarui data profil, nama lengkap, atau email moderator.</p>
        </div>
        <a href="<?= base_url('modules/moderators/index.php') ?>" class="inline-flex items-center space-x-1.5 px-3 py-2 text-xs font-semibold text-slate-600 hover:text-slate-900 bg-white hover:bg-slate-100 rounded-xl border border-slate-200 transition-colors shadow-sm">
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

            <!-- Nama Lengkap -->
            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Nama Lengkap <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <input type="text" name="name" id="name" value="<?= e($_POST['name'] ?? $mod['name']) ?>" class="input-field pl-10" required>
                </div>
            </div>

            <!-- Username -->
            <div>
                <label for="username" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Username <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 font-bold text-xs">
                        @
                    </div>
                    <input type="text" name="username" id="username" value="<?= e($_POST['username'] ?? $mod['username']) ?>" class="input-field pl-10 font-mono" required>
                </div>
            </div>

            <!-- Email (Opsional) -->
            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Email <span class="text-slate-400 font-normal">(Opsional)</span>
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <input type="email" name="email" id="email" value="<?= e($_POST['email'] ?? $mod['email'] ?? '') ?>" placeholder="alamat@email.com" class="input-field pl-10">
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                <a href="<?= base_url('modules/moderators/index.php') ?>" class="px-5 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition-colors">
                    Batal
                </a>
                <button type="submit" class="btn-primary space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span>Update Moderator</span>
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>