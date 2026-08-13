<?php
// modules/auth/login.php
$page_title = 'Login ke StreamDash';
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';

// ------------------------------------------------------------------
// 1. CEK FLAG "BARU SAJA LOGIN" UNTUK MENAMPILKAN ANIMASI
// ------------------------------------------------------------------
if (isLoggedIn() && isset($_SESSION['just_logged_in'])) {
    // Hapus flag agar tidak muncul lagi di refresh berikutnya
    unset($_SESSION['just_logged_in']);
    $user_name = $_SESSION['user_name'] ?? 'Pengguna';

    // Tampilkan halaman animasi Lottie (tanpa header/footer)
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://lottie.host/483ec521-1d47-4810-8f00-963d482c593a/JYtHWc2W9r.json">
        <title>Login Berhasil - StreamDash</title>
        <!-- Load library DotLottie -->
        <script
  src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.9.4/dist/dotlottie-wc.js"
  type="module"
></script>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
                background: #f8fafc;
                font-family: system-ui, -apple-system, sans-serif;
            }
            .container {
                text-align: center;
                padding: 1rem;
            }
            .message {
                margin-top: 1rem;
                font-size: 1.8rem;
                font-weight: 700;
                color: #0f172a;
            }
            .sub {
                margin-top: 0.25rem;
                color: #64748b;
                font-size: 1rem;
            }
            .redirect-note {
                margin-top: 1.5rem;
                color: #94a3b8;
                font-size: 0.85rem;
            }
        </style>
        <script>
            // Redirect ke dashboard setelah 3 detik
            setTimeout(function() {
                window.location.href = '<?= base_url('modules/dashboard/index.php') ?>';
            }, 2500);
        </script>
    </head>
    <body>
        <div class="container">
            <!-- Animasi Lottie sesuai permintaan -->
            <dotlottie-wc
  src="https://lottie.host/7cda92c4-800c-43a3-86cb-d183503def13/g6PE6iUObT.json"
  style="width: 300px;height: 300px"
  autoplay
  loop
></dotlottie-wc>
            <div class="message">Login Berhasil</div>
            <!-- <div class="sub">Selamat datang, <?= htmlspecialchars($user_name) ?></div> -->
            <p class="redirect-note">Anda akan dialihkan ke dashboard...</p>
        </div>
    </body>
    </html>
    <?php
    exit; // Hentikan eksekusi script, tidak perlu melanjutkan ke bawah
}

// ------------------------------------------------------------------
// 2. JIKA SUDAH LOGIN (tanpa flag), LANGSUNG REDIRECT KE DASHBOARD
// ------------------------------------------------------------------
if (isLoggedIn()) {
    redirect(base_url('modules/dashboard/index.php'));
}

// ------------------------------------------------------------------
// 3. PROSES LOGIN (FORM SUBMISSION)
// ------------------------------------------------------------------
$pdo = Database::getConnection();
$error = ''; $username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Token CSRF tidak valid atau telah kadaluarsa.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $error = 'Username dan password wajib diisi.';
        } else {
            // Ambil user dan data workspace terkait
            $sql = "SELECT u.*, w.name as workspace_name, w.logo as workspace_logo, w.theme as workspace_theme 
                    FROM users u 
                    JOIN workspaces w ON u.workspace_id = w.id 
                    WHERE u.username = :username";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                // Login sukses: regenerasi session ID untuk keamanan
                session_regenerate_id(true);
                $_SESSION['user_id']          = $user['id'];
                $_SESSION['user_name']        = $user['name'];
                $_SESSION['username']         = $user['username'];
                $_SESSION['role']             = $user['role'];
                $_SESSION['workspace_id']     = $user['workspace_id'];
                $_SESSION['workspace_name']   = $user['workspace_name'];
                $_SESSION['workspace_logo']   = $user['workspace_logo'];
                $_SESSION['workspace_theme']  = $user['workspace_theme'];

                // Catat Log Aktivitas
                logActivity($pdo, $user['workspace_id'], $user['id'], "Pengguna '@{$user['username']}' berhasil masuk ke sistem.");

                // Set flag untuk menampilkan animasi di halaman ini
                $_SESSION['just_logged_in'] = true;

                // Redirect ke halaman yang sama (login.php) agar animasi tampil
                redirect(base_url('modules/auth/login.php'));
            } else {
                $error = 'Username atau password yang Anda masukkan salah.';
            }
        }
    }
}

// ------------------------------------------------------------------
// 4. TAMPILKAN FORM LOGIN (jika tidak ada error dan belum login)
// ------------------------------------------------------------------
require_once __DIR__ . '/../../includes/header.php';
?>

<link href="https://lottie.host/483ec521-1d47-4810-8f00-963d482c593a/JYtHWc2W9r.json">
<script
  src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.9.4/dist/dotlottie-wc.js"
  type="module"
></script>

<!-- Wrapper Utama dengan Flexbox Centered & Padding Khusus Mobile -->
<div class="min-h-[80vh] sm:min-h-[85vh] w-full flex items-center justify-center px-4 sm:px-6 lg:px-8 pt-14 pb-10 sm:py-8">
    <div class="max-w-md w-full mx-auto space-y-6">
        
        <!-- Brand Header Logo / Title -->
        <div class="text-center space-y-2">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-brand-primary text-white flex items-center justify-center shadow-lg shadow-brand-primary/30">
                <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo StreamDash" class="w-full h-full object-contain filter brightness-0 invert">
            </div>
            <h1 class="text-2xl font-extrabold text-brand-primary tracking-tight">STREAMDASH</h1>
            <p class="text-xs text-slate-500">Sistem manajemen orderan dari live stream anda</p>
        </div>

        <!-- Card Container Login -->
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

                <!-- Username -->
                <div>
                    <label for="username" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Username <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 font-bold text-xs">
                            <dotlottie-wc
  src="https://lottie.host/f4cf597e-4dee-4c12-b8ae-41d44b9ec7ec/SjasMchYYx.json"
  style="width: 20px;height: 20px"
  autoplay
  loop
></dotlottie-wc>
                        </div>
                        <input type="text" name="username" id="username" value="<?= e($username) ?>" placeholder="Masukkan username Anda" class="input-field pl-10 font-mono text-xs w-full" required autofocus>
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Password <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <dotlottie-wc
  src="https://lottie.host/483ec521-1d47-4810-8f00-963d482c593a/JYtHWc2W9r.json"
  style="width: 20px;height: 20px"
  autoplay
  loop
></dotlottie-wc>

                        </div>
                        <input type="password" name="password" id="password" placeholder="••••••••" class="input-field pl-10 text-xs w-full" required>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button type="submit" class="btn-primary w-full py-3 rounded-xl font-bold text-xs tracking-wide shadow-lg shadow-brand-primary/20 flex items-center justify-center space-x-2">
                        <span>Masuk ke Dashboard</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </form>

            <!-- Register Link Footer -->
            <div class="mt-6 pt-5 border-t border-slate-100 text-center text-xs text-slate-500">
                Belum punya workspace atau akun? 
                <a href="<?= base_url('daftar.php') ?>" class="font-bold text-brand-primary hover:underline ml-1">
                    Daftar di sini
                </a>
            </div>

        </div>

        <!-- Tombol Kembali ke Beranda -->
        <div class="text-center">
            <a href="<?= base_url('index.php') ?>" class="inline-flex items-center space-x-2 text-xs font-semibold text-slate-500 hover:text-brand-primary transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

    </div>
</div>