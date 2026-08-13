<?php
// modules/profile/index.php
$page_title = 'Profil Saya';
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';

if (!isLoggedIn()) {
    redirect(base_url('modules/auth/login.php'));
}

$user = getCurrentUser();
$pdo = Database::getConnection();
$workspace_id = $_SESSION['workspace_id'];
$user_id = $_SESSION['user_id'];

$error = '';
$success = '';

// 1. Eksekusi Form Submission (Sebelum HTML Rendered)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Token CSRF tidak valid atau telah kadaluarsa.';
    } else {
        $name             = trim($_POST['name'] ?? '');
        $email            = trim($_POST['email'] ?? '');
        $current_password = $_POST['current_password'] ?? '';
        $new_password     = $_POST['new_password'] ?? '';

        if (empty($name)) {
            $error = 'Nama lengkap wajib diisi.';
        } else {
            $passwordUpdated = false;

            // Validasi jika pengguna ingin mengganti password
            if (!empty($current_password) || !empty($new_password)) {
                if (empty($current_password) || empty($new_password)) {
                    $error = 'Untuk memperbarui password, harap isi password saat ini dan password baru.';
                } else {
                    $check = $pdo->prepare("SELECT password FROM users WHERE id = :id");
                    $check->execute([':id' => $user_id]);
                    $userDataPass = $check->fetch();

                    if (!$userDataPass || !password_verify($current_password, $userDataPass['password'])) {
                        $error = 'Password saat ini salah.';
                    } elseif (strlen($new_password) < 6) {
                        $error = 'Password baru minimal 6 karakter.';
                    } else {
                        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                        $sqlPass = "UPDATE users SET password = :password WHERE id = :id";
                        $stmtPass = $pdo->prepare($sqlPass);
                        $stmtPass->execute([':password' => $hashed, ':id' => $user_id]);
                        $passwordUpdated = true;
                    }
                }
            }

            // Jalankan update profil dasar jika tidak ada error
            if (empty($error)) {
                $sql = "UPDATE users SET name = :name, email = :email WHERE id = :id AND workspace_id = :workspace_id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':name'         => $name,
                    ':email'        => $email ?: null,
                    ':id'           => $user_id,
                    ':workspace_id' => $workspace_id,
                ]);

                $_SESSION['user_name'] = $name;

                if ($passwordUpdated) {
                    $success = 'Profil dan password Anda berhasil diperbarui.';
                } else {
                    $success = 'Profil Anda berhasil diperbarui.';
                }

                logActivity($pdo, $workspace_id, $user_id, "Memperbarui profil akun.");
            }
        }
    }
}

// 2. Ambil Data Terbaru User
$sqlUser = "SELECT * FROM users WHERE id = :id AND workspace_id = :workspace_id";
$stmt = $pdo->prepare($sqlUser);
$stmt->execute([':id' => $user_id, ':workspace_id' => $workspace_id]);
$userData = $stmt->fetch();

// 3. Render Layout Header & Sidebar Template
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';
?>

<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header Page Banner -->
    <div class="flex items-center justify-between pb-2 border-b border-brand-primary/10">
        <div>
            <h1 class="text-2xl font-extrabold text-brand-primary tracking-tight">Profil Saya</h1>
            <p class="text-xs text-slate-500 mt-1">Kelola informasi pribadi, identitas akun, dan keamanan kata sandi Anda.</p>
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

    <!-- User Header Profile Card -->
    <div class="card p-6 bg-gradient-to-r from-brand-primary/5 via-slate-50 to-white border border-slate-200">
        <div class="flex items-center space-x-4">
            <div class="w-16 h-16 rounded-2xl bg-brand-primary text-white flex items-center justify-center font-extrabold text-2xl shadow-md">
                <?= strtoupper(substr($userData['name'], 0, 1)) ?>
            </div>
            <div>
                <h2 class="text-lg font-extrabold text-slate-800"><?= e($userData['name']) ?></h2>
                <div class="flex items-center space-x-2 mt-1">
                    <span class="text-xs font-mono text-slate-500">@<?= e($userData['username']) ?></span>
                    <span class="text-slate-300">•</span>
                    <?php if ($userData['role'] === 'OWNER'): ?>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">Owner Workspace</span>
                    <?php else: ?>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-sky-100 text-sky-800 border border-sky-200">Moderator</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Edit Profil Card -->
    <div class="card p-6 md:p-8">
        <form method="POST" action="" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

            <!-- Section 1: Informasi Pengguna -->
            <div class="space-y-4">
                <div class="flex items-center space-x-2 pb-2 border-b border-slate-100">
                    <svg class="w-4 h-4 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Informasi Dasar</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Nama Lengkap -->
                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <input type="text" name="name" id="name" value="<?= e($userData['name']) ?>" class="input-field pl-10" required>
                        </div>
                    </div>

                    <!-- Username (Readonly) -->
                    <div>
                        <label for="username" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Username <span class="text-slate-400 font-normal">(Tidak Dapat Diubah)</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 font-bold text-xs">
                                @
                            </div>
                            <input type="text" name="username" id="username" value="<?= e($userData['username']) ?>" class="input-field pl-10 bg-slate-100 text-slate-500 cursor-not-allowed font-mono" readonly>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Email <span class="text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <input type="email" name="email" id="email" value="<?= e($userData['email'] ?? '') ?>" placeholder="alamat@email.com" class="input-field pl-10">
                        </div>
                    </div>

                    <!-- Role (Readonly) -->
                    <div>
                        <label for="role" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Hak Akses / Role
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <input type="text" name="role" id="role" value="<?= e($userData['role']) ?>" class="input-field pl-10 bg-slate-100 text-slate-500 cursor-not-allowed font-bold" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 2: Keamanan & Ganti Password -->
            <div class="space-y-4 pt-4 border-t border-slate-100">
                <div class="flex items-center space-x-2 pb-2 border-b border-slate-100">
                    <svg class="w-4 h-4 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Ganti Password</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Password saat ini -->
                    <div>
                        <label for="current_password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Password Saat Ini
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 0121 9z"/></svg>
                            </div>
                            <input type="password" name="current_password" id="current_password" placeholder="Kosongkan jika tidak diubah" class="input-field pl-10">
                        </div>
                    </div>

                    <!-- Password baru -->
                    <div>
                        <label for="new_password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Password Baru
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <input type="password" name="new_password" id="new_password" placeholder="Minimal 6 karakter" class="input-field pl-10" minlength="6">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Submit Button -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
                <button type="submit" class="btn-primary space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>Update Profil Saya</span>
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>