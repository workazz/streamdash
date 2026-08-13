<?php
// modules/auth/register.php
$page_title = 'Daftar Workspace & Akun';
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';

// Jika sudah login, redirect langsung ke dashboard
if (isLoggedIn()) {
    redirect(base_url('modules/dashboard/index.php'));
}

$pdo = Database::getConnection();
$error = '';
$workspace_name = '';
$name = '';
$username = '';
$email = '';

// Eksekusi Form Submission (Sebelum HTML Rendered)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Token CSRF tidak valid atau telah kadaluarsa.';
    } else {
        $workspace_name   = trim($_POST['workspace_name'] ?? '');
        $name             = trim($_POST['name'] ?? '');
        $username         = trim($_POST['username'] ?? '');
        $email            = trim($_POST['email'] ?? '');
        $password         = $_POST['password'] ?? '';
        $password_confirm = $_POST['password_confirm'] ?? '';

        // Validasi input
        if (empty($workspace_name) || empty($name) || empty($username) || empty($password)) {
            $error = 'Semua field wajib diisi kecuali email.';
        } elseif ($password !== $password_confirm) {
            $error = 'Konfirmasi password baru tidak cocok.';
        } elseif (strlen($password) < 6) {
            $error = 'Password minimal harus terdiri dari 6 karakter.';
        } else {
            // Cek keunikan username
            $check = $pdo->prepare("SELECT id FROM users WHERE username = :username");
            $check->execute([':username' => $username]);
            
            if ($check->fetch()) {
                $error = 'Username sudah digunakan oleh akun lain.';
            } else {
                // Mulai Database Transaction
                $pdo->beginTransaction();
                try {
                    // 1. Buat Workspace Baru
                    $sql1 = "INSERT INTO workspaces (name) VALUES (:name)";
                    $stmt1 = $pdo->prepare($sql1);
                    $stmt1->execute([':name' => $workspace_name]);
                    $workspace_id = $pdo->lastInsertId();

                    // 2. Hash Password
                    $hashed = password_hash($password, PASSWORD_DEFAULT);

                    // 3. Buat Akun User Owner
                    $sql2 = "INSERT INTO users (workspace_id, name, username, email, password, role) 
                             VALUES (:workspace_id, :name, :username, :email, :password, 'OWNER')";
                    $stmt2 = $pdo->prepare($sql2);
                    $stmt2->execute([
                        ':workspace_id' => $workspace_id,
                        ':name'         => $name,
                        ':username'     => $username,
                        ':email'        => $email ?: null,
                        ':password'     => $hashed,
                    ]);
                    $user_id = $pdo->lastInsertId();

                    // 4. Catat Log Aktivitas Pendaftaran
                    $logSql = "INSERT INTO activity_logs (workspace_id, user_id, action) VALUES (:workspace_id, :user_id, :action)";
                    $logStmt = $pdo->prepare($logSql);
                    $logStmt->execute([
                        ':workspace_id' => $workspace_id,
                        ':user_id'      => $user_id,
                        ':action'       => "Pengguna '@{$username}' mendaftarkan workspace baru '{$workspace_name}'."
                    ]);

                    $pdo->commit();
                    redirect(base_url('modules/auth/login.php'), 'Registrasi workspace berhasil! Silakan masuk menggunakan akun Anda.', 'success');
                } catch (Exception $e) {
                    $pdo->rollBack();
                    $error = 'Terjadi kesalahan sistem: ' . $e->getMessage();
                }
            }
        }
    }
}

// Render Layout Template
require_once __DIR__ . '/../../includes/header.php';
?>

<!-- Wrapper Utama dengan Flexbox Centered agar Selalu di Tengah dan Responsif -->
<div class="min-h-[90vh] w-full flex items-center justify-center px-4 sm:px-6 lg:px-8 py-8">
    <div class="max-w-md w-full mx-auto space-y-6">
        
        <!-- Brand Header Logo / Title -->
        <div class="text-center space-y-2">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-brand-primary text-white flex items-center justify-center shadow-lg shadow-brand-primary/30">
                <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo StreamDash" class="w-full h-full object-contain filter brightness-0 invert">
            </div>
            <h1 class="text-2xl font-extrabold text-brand-primary tracking-tight">Buat Workspace Baru</h1>
            <p class="text-xs text-slate-500">Daftarkan tim live streaming & mulai kelola order MLBB profesional.</p>
        </div>

        <!-- Card Container Registrasi -->
        <div class="card p-6 sm:p-8 shadow-xl border border-slate-200/80 bg-white rounded-2xl">
            
            <!-- Alert Error Banner -->
            <?php if (!empty($error)): ?>
                <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 flex items-center space-x-3 text-xs font-medium">
                    <svg class="w-5 h-5 text-rose-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                    <span><?= e($error) ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">

                <!-- Nama Workspace -->
                <div>
                    <label for="workspace_name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Nama Workspace <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <input type="text" name="workspace_name" id="workspace_name" value="<?= e($workspace_name) ?>" placeholder="Contoh: Team Elite MLBB" class="input-field pl-10 text-xs w-full" required autofocus>
                    </div>
                </div>

                <!-- Nama Lengkap Owner -->
                <div>
                    <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Nama Lengkap Anda <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <input type="text" name="name" id="name" value="<?= e($name) ?>" placeholder="Contoh: Budi Santoso" class="input-field pl-10 text-xs w-full" required>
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
                        <input type="text" name="username" id="username" value="<?= e($username) ?>" placeholder="budis" class="input-field pl-10 font-mono text-xs w-full" required>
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
                        <input type="email" name="email" id="email" value="<?= e($email) ?>" placeholder="budi@example.com" class="input-field pl-10 text-xs w-full">
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Password <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <input type="password" name="password" id="password" placeholder="Minimal 6 karakter" class="input-field pl-10 text-xs w-full" required minlength="6">
                    </div>
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label for="password_confirm" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Konfirmasi Password <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <input type="password" name="password_confirm" id="password_confirm" placeholder="Ulangi password baru" class="input-field pl-10 text-xs w-full" required minlength="6">
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-3">
                    <button type="submit" class="btn-primary w-full py-3 rounded-xl font-bold text-xs tracking-wide shadow-lg shadow-brand-primary/20 flex items-center justify-center space-x-2">
                        <span>Daftar Sekarang</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </form>

            <!-- Login Link Footer -->
            <div class="mt-6 pt-5 border-t border-slate-100 text-center text-xs text-slate-500">
                Sudah punya akun? 
                <a href="<?= base_url('modules/auth/login.php') ?>" class="font-bold text-brand-primary hover:underline ml-1">
                    Login di sini
                </a>
            </div>

        </div>
    </div>
</div>