<?php
/**
 * StreamDash Registration Page
 * 
 * Halaman formulir pendaftaran akun/workspace baru StreamDash
 * yang terhubung langsung dengan WhatsApp Admin.
 */

// Muat konfigurasi jika file tersedia
if (file_exists(__DIR__ . '/config/app.php')) {
    require_once __DIR__ . '/config/app.php';
}

// Fallback jika fungsi base_url belum terdefinisi
if (!function_exists('base_url')) {
    function base_url($path = '') {
        return '/' . ltrim($path, '/');
    }
}

// ===================================================
// KONFIGURASI ADMIN STREAMDASH
// ===================================================
// Masukkan nomor WA Admin (format: 62..., tanpa tanda + atau angka 0 di depan)
$admin_wa = "6283801768019"; 

// ===================================================
// LOGIKA PEMPROSESAN FORM
// ===================================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);
    $email    = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $nohp     = filter_input(INPUT_POST, 'nohp', FILTER_SANITIZE_SPECIAL_CHARS);

    // Format pesan WhatsApp pendaftaran StreamDash
    $pesan  = "🚀 *PERMINTAAN AKUN / WORKSPACE STREAMDASH*\n";
    $pesan .= "----------------------------------\n";
    $pesan .= "👤 *Username:* " . $username . "\n";
    $pesan .= "📧 *Email:* " . $email . "\n";
    $pesan .= "📱 *No. WhatsApp:* " . $nohp . "\n";
    $pesan .= "----------------------------------\n";
    $pesan .= "Halo Admin StreamDash, saya ingin mendaftar dan membuat workspace baru. Mohon bantu proses aktivasi akun saya. Terima kasih!";

    $pesan_encoded = urlencode($pesan);
    $wa_url = "https://api.whatsapp.com/send?phone={$admin_wa}&text={$pesan_encoded}";

    // Redirect ke WA
    header("Location: " . $wa_url);
    exit;
}
?>
<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Workspace — StreamDash Management</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome Icon CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            primary: '#064e3b',   // Emerald Deep Dark
                            secondary: '#10b981', // Emerald Bright
                            dark: '#022c22',
                            bg: '#f8fafc'
                        }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body class="min-h-full bg-slate-50 text-slate-800 font-sans antialiased flex flex-col justify-between selection:bg-emerald-500 selection:text-white">

    <!-- Content Utama Layout 2 Kolom -->
    <main class="flex-1 px-4 max-w-7xl mx-auto w-full flex items-center mt-5">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center w-full my-auto">
            
            <!-- KOLOM KIRI: Konten Informasi & Benefit (Di Mobile Muncul Ke-2) -->
            <div class="lg:col-span-7 space-y-8 pr-0 lg:pr-6 order-2 lg:order-1">
                <!-- Daftar Keunggulan / Benefits -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-sm flex items-start space-x-3">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-brand-primary flex items-center justify-center font-bold shrink-0">
                            <i class="fa-solid fa-shield-halved text-sm"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900">100% Isolasi Database</h4>
                            <p class="text-[11px] text-slate-500 mt-0.5">Data pesanan dan keuangan Anda terisolasi aman dari workspace lain.</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-sm flex items-start space-x-3">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-brand-primary flex items-center justify-center font-bold shrink-0">
                            <i class="fa-solid fa-users text-sm"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900">Multi-Role Moderator</h4>
                            <p class="text-[11px] text-slate-500 mt-0.5">Tambah staf operasional tanpa memberikan akses pengaturan sensitif.</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-sm flex items-start space-x-3">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-brand-primary flex items-center justify-center font-bold shrink-0">
                            <i class="fa-solid fa-bell text-sm"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900">Badge Pending Order</h4>
                            <p class="text-[11px] text-slate-500 mt-0.5">Notifikasi otomatis di dashboard untuk pesanan yang perlu diproses.</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-sm flex items-start space-x-3">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-brand-primary flex items-center justify-center font-bold shrink-0">
                            <i class="fa-solid fa-file-pdf text-sm"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900">Ekspor Laporan PDF</h4>
                            <p class="text-[11px] text-slate-500 mt-0.5">Unduh rekapitulasi pendapatan harian, bulanan, dan per layanan.</p>
                        </div>
                    </div>
                </div>

                <!-- Step Alur Pendaftaran -->
                <div class="bg-emerald-900/5 border border-emerald-900/10 rounded-2xl p-5 space-y-3">
                    <h3 class="text-xs font-extrabold text-brand-primary uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-list-check"></i> Alur Pendaftaran Workspace:
                    </h3>
                    <div class="grid grid-cols-3 gap-2 text-center text-[11px]">
                        <div class="p-2 rounded-xl bg-white border border-slate-200 font-medium">
                            <span class="block font-bold text-emerald-700">1. Isi Form</span>
                            <span class="text-slate-500 text-[10px]">Kirim data utama</span>
                        </div>
                        <div class="p-2 rounded-xl bg-white border border-slate-200 font-medium">
                            <span class="block font-bold text-emerald-700">2. Chat Admin</span>
                            <span class="text-slate-500 text-[10px]">Konfirmasi via WA</span>
                        </div>
                        <div class="p-2 rounded-xl bg-white border border-slate-200 font-medium">
                            <span class="block font-bold text-emerald-700">3. Siap Pakai</span>
                            <span class="text-slate-500 text-[10px]">Login Owner aktif</span>
                        </div>
                    </div>
                </div>

                <!-- Mini Proof / Social Proof -->
                <div class="flex items-center space-x-6 text-slate-600 text-xs font-medium pt-2 border-t border-slate-200">
                    <div class="flex items-center space-x-2">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                        <span>Akses Seumur Hidup</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                        <span>Bantuan Setting 24/7</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
                        <span>Update Sistem Gratis</span>
                    </div>
                </div>

            </div>

            <!-- KOLOM KANAN: Form Pendaftaran (Di Mobile Muncul Ke-1 / Paling Atas) -->
            <div class="lg:col-span-5 order-1 lg:order-2">
                <div class="bg-white border border-slate-200/80 rounded-3xl shadow-xl p-6 sm:p-8 space-y-6 relative overflow-hidden">
                    
                    <!-- Accent Decor Top Bar -->
                    <div class="absolute top-0 left-0 right-0 h-2.5 bg-gradient-to-r from-emerald-600 via-brand-primary to-emerald-800"></div>

                    <!-- Tombol Navigasi Kembali Cepat -->
                    <div class="flex justify-between items-center text-xs">
                        <a href="<?= base_url('index.php') ?>" class="inline-flex items-center space-x-1.5 font-bold text-slate-500 hover:text-brand-primary transition-colors">
                            <i class="fa-solid fa-arrow-left"></i>
                            <span>Kembali ke Beranda</span>
                        </a>
                        <span class="text-[10px] uppercase font-extrabold tracking-wider bg-emerald-100 text-emerald-800 px-2.5 py-0.5 rounded-full">Owner Account</span>
                    </div>

                    <!-- Badge & Title Header -->
                    <div class="text-center space-y-1.5 pt-2">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-brand-primary flex items-center justify-center font-bold mx-auto mb-3 shadow-inner">
                            <i class="fa-solid fa-user-plus text-xl"></i>
                        </div>
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight">Daftar Workspace</h2>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Lengkapi identitas di bawah untuk pembuatan akun Owner baru.
                        </p>
                    </div>

                    <!-- Form Pendaftaran -->
                    <form action="" method="POST" class="space-y-4">
                        
                        <!-- Field Username -->
                        <div class="space-y-1.5">
                            <label for="username" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Username Utama</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <i class="fa-regular fa-user text-sm"></i>
                                </span>
                                <input type="text" id="username" name="username" placeholder="Contoh: streamer_pro" required
                                    class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-10 pr-4 py-3 text-xs font-medium text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/20 transition-all">
                            </div>
                        </div>

                        <!-- Field Email -->
                        <div class="space-y-1.5">
                            <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Email Bisnis</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <i class="fa-regular fa-envelope text-sm"></i>
                                </span>
                                <input type="email" id="email" name="email" placeholder="nama@email.com" required
                                    class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-10 pr-4 py-3 text-xs font-medium text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/20 transition-all">
                            </div>
                        </div>

                        <!-- Field No. HP -->
                        <div class="space-y-1.5">
                            <label for="nohp" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">No. WhatsApp Aktif</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <i class="fa-brands fa-whatsapp text-sm"></i>
                                </span>
                                <input type="tel" id="nohp" name="nohp" placeholder="08xxxxxxxxxx" required
                                    class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-10 pr-4 py-3 text-xs font-medium text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/20 transition-all">
                            </div>
                        </div>

                        <!-- Info Box -->
                        <div class="p-3.5 rounded-2xl bg-emerald-50/70 border border-emerald-200/60 flex items-start space-x-2.5">
                            <i class="fa-solid fa-circle-info text-emerald-700 text-sm mt-0.5"></i>
                            <p class="text-[11px] text-emerald-800 font-medium leading-relaxed">
                                Setelah klik tombol di bawah, Anda akan otomatis diarahkan ke Chat WhatsApp Admin StreamDash.
                            </p>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" 
                            class="w-full py-3.5 px-4 rounded-2xl font-bold text-xs bg-brand-primary text-white hover:bg-emerald-900 transition-all shadow-lg shadow-brand-primary/25 flex items-center justify-center space-x-2 cursor-pointer group">
                            <i class="fa-brands fa-whatsapp text-base group-hover:scale-110 transition-transform"></i>
                            <span>Hubungi Admin Untuk Daftar</span>
                        </button>

                    </form>

                    <!-- Footer Card -->
                    <div class="pt-2 text-center border-t border-slate-100">
                        <p class="text-[11px] text-slate-500">
                            Sudah punya workspace? 
                            <a href="<?= base_url('modules/auth/login.php') ?>" class="font-bold text-brand-primary hover:underline">Masuk Sekarang</a>
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </main>

    <!-- Footer Landing Page -->
    <footer class="bg-white border-t border-slate-200 py-6 text-xs text-slate-500 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center space-x-2">
                <span class="font-bold text-brand-primary">STREAMDASH</span>
                <span>&copy; <?= date('Y') ?> All rights reserved.</span>
            </div>
            <div class="flex items-center space-x-4 text-xs font-semibold">
                <a href="<?= base_url('index.php#fitur') ?>" class="hover:text-brand-primary transition-colors">Fitur</a>
                <a href="<?= base_url('index.php#carakerja') ?>" class="hover:text-brand-primary transition-colors">Cara Kerja</a>
                <a href="<?= base_url('index.php#faq') ?>" class="hover:text-brand-primary transition-colors">FAQ</a>
            </div>
        </div>
    </footer>

</body>
</html>