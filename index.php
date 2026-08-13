<?php
/**
 * StreamDash Landing Page & Entry Point
 * 
 * Gerbang utama aplikasi yang menyambut pengunjung dengan halaman informasi produk
 * yang kaya fitur sebelum masuk atau mendaftarkan workspace baru.
 */

require_once __DIR__ . '/config/app.php';

$is_logged = isLoggedIn();
?>
<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StreamDash — MLBB Live Stream & Order Management System</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script
  src="https://unpkg.com/@lottiefiles/dotlottie-wc@0.9.4/dist/dotlottie-wc.js"
  type="module"
></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            primary: '#064e3b', // Emerald Deep Dark
                            secondary: '#10b981',
                            dark: '#022c22',
                            bg: '#f8fafc'
                        }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link href="https://lottie.host/c70d2d01-5c10-42e3-b2ed-85199a418336/L6un4BsyTY.json">
</head>
<body class="h-full bg-slate-50 text-slate-800 font-sans antialiased flex flex-col justify-between selection:bg-emerald-500 selection:text-white">

    <!-- Navbar Landing Page (Floating / Mengambang di Tengah) -->
    <header class="w-full fixed top-4 z-50 px-4">
        <div class="max-w-5xl mx-auto bg-white/2 backdrop-blur-md border border-slate-100/80 rounded-3xl shadow-lg px-5 py-3 flex items-center justify-between">
            
            <!-- Brand Logo -->
            <div class="flex items-center space-x-2.5">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center shadow-md shadow-[#1D4533]/20 overflow-hidden p-1.5" style="background-color: #1D4533;">
                    <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo StreamDash" class="w-full h-full object-contain filter brightness-0 invert">
                </div>
                <div>
                    <span class="text-sm font-extrabold text-brand-primary tracking-tight block leading-none">STREAMDASH</span>
                    <span class="text-[9px] font-bold text-emerald-600 uppercase tracking-widest mt-0.5 block">Management</span>
                </div>
            </div>

            <!-- Nav Links (Desktop) -->
            <nav class="hidden md:flex items-center space-x-6 text-xs font-bold text-slate-800 uppercase tracking-wider">
                <a href="#fitur" class="hover:text-brand-primary transition-colors">Fitur</a>
                <a href="#carakerja" class="hover:text-brand-primary transition-colors">Cara Kerja</a>
                <a href="#peran" class="hover:text-brand-primary transition-colors">Hak Akses</a>
                <a href="#faq" class="hover:text-brand-primary transition-colors">FAQ</a>
            </nav>

            <!-- Action Navigation -->
            <div class="flex items-center space-x-2">
                <?php if ($is_logged): ?>
                    <a href="<?= base_url('modules/dashboard/index.php') ?>" class="px-4 py-2 rounded-xl text-xs font-bold bg-brand-primary text-white hover:bg-emerald-900 transition-all shadow-md shadow-brand-primary/20 flex items-center space-x-1.5">
                        <span>Dashboard</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                <?php else: ?>
                    <a href="<?= base_url('modules/auth/login.php') ?>" class="px-4 py-2 rounded-xl text-xs font-bold bg-brand-primary text-white hover:bg-emerald-900 transition-all shadow-md shadow-brand-primary/20 flex items-center space-x-1.5">
                        <span>Login</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Main Container (Ditambah padding atas pt-28 agar tidak tertutup navbar yang floating) -->
    <main class="flex-1 pt-0">
        
        <!-- Hero Section dengan Background Gambar -->
<div class="relative bg-cover bg-center bg-no-repeat" style="background-image: url('<?= base_url('assets/img/background2.png') ?>');">

    <!-- Konten Hero (tetap di atas overlay) -->
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-20 lg:pt-28 lg:pb-40 z-10">
        <div class="text-center max-w-3xl mx-auto space-y-6">
            <!-- Badge Atas -->
            <div class="inline-flex items-center mt-12 space-x-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 shadow-sm">
                <dotlottie-wc
                    src="https://lottie.host/ade31238-8a0a-40df-9f63-f9faec3eb6fb/RdeJG0EBHi.json"
                    style="width: 20px;height: 20px"
                    autoplay loop>
                </dotlottie-wc>
                <span>Platform Workspace No. 1 untuk Streamer</span>
            </div>

            <!-- Judul Utama -->
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-slate-900 tracking-tight leading-tight">
                Kelola Order & Live Streaming Lebih <span class="text-brand-primary">Profesional</span>.
            </h1>

            <!-- Subjudul -->
            <p class="text-base sm:text-lg text-slate-600 font-normal leading-relaxed">
                StreamDash adalah solusi manajemen terpadu bagi tim kreator, joki, dan moderator Mobile Legends. Pantau pesanan masuk secara real-time, atur layanan kustom, dan audit aktivitas tim dalam satu kendali terpusat.
            </p>
        </div>

        <!-- Tombol CTA Daftar -->
            <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="<?= base_url('daftar.php') ?>" class="w-full sm:w-auto px-8 py-3.5 rounded-2xl font-bold text-xs bg-brand-primary text-white hover:bg-emerald-900 transition-all shadow-lg shadow-brand-primary/25 flex items-center justify-center space-x-2">
                    <span>Hubungi Admin Untuk Daftar</span>
                </a>
            </div>

        <!-- Stats Bar (Social Proof) -->
        <div class="mt-20 py-8 px-6 bg-white/20 backdrop-blur-sm rounded-3xl border shadow-sm grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-3xl font-black text-brand-primary">100%</div>
                <div class="text-xs text-slate-700 uppercase tracking-widest mt-1 font-bold">Isolasi Workspace</div>
            </div>
            <div>
                <div class="text-3xl font-black text-brand-primary">Real-Time</div>
                <div class="text-xs text-slate-700 uppercase tracking-widest mt-1 font-bold">Badge Pending Order</div>
            </div>
            <div>
                <div class="text-3xl font-black text-brand-primary">Multi-Role</div>
                <div class="text-xs text-slate-700 uppercase tracking-widest mt-1 font-bold">Owner & Moderator</div>
            </div>
            <div>
                <div class="text-3xl font-black text-brand-primary">Audit Log</div>
                <div class="text-xs text-slate-700 uppercase tracking-widest mt-1 font-bold">Rekam Jejak Tim</div>
            </div>
        </div>
    </div>
</div>

            <!-- Features Grid Section -->
            <div id="fitur" class="mt-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-16 space-y-3">
                    <span class="text-xs font-bold text-emerald-700 bg-emerald-100 px-3 py-1 rounded-full uppercase tracking-wider">Fitur Komprehensif</span>
                    <h2 class="text-3xl font-black text-slate-900 tracking-tight">Semua yang Dibutuhkan Streamer MLBB</h2>
                    <p class="text-sm text-slate-500">Dirancang khusus untuk mengeliminasi pencatatan manual yang berantakan dan rawan salah hitung.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Fitur 1 -->
                    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-brand-primary flex items-center justify-center font-bold overflow-hidden">
                            <dotlottie-wc
                              src="https://lottie.host/260cd62f-2c03-4810-af1a-9d90b4d90475/8Vd2iw1v3p.json"
                              style="width: 50px;height: 50px"
                              autoplay
                              loop
                            ></dotlottie-wc>
                        </div>
                        <h3 class="text-base font-bold text-slate-800">Manajemen Order</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Catat pesanan game dengan ID ML, Nickname, nomor invoice otomatis, serta status (Pending, Diproses, Selesai, Cancel).</p>
                    </div>

                    <!-- Fitur 2 -->
                    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center font-bold overflow-hidden">
                            <dotlottie-wc
                              src="https://lottie.host/eee46f98-0f6b-4a69-9d57-c353f65ad5f8/E18FimRkJz.json"
                              style="width: 50px;height: 50px"
                              autoplay
                              loop
                            ></dotlottie-wc>
                        </div>
                        <h3 class="text-base font-bold text-slate-800">Multi-Role Tim</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Kelola hak akses anggota tim sebagai Owner (Full Control) atau Moderator (Operasional) secara aman berbasis workspace.</p>
                    </div>

                    <!-- Fitur 3 -->
                    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold overflow-hidden">
                           <dotlottie-wc
                              src="https://lottie.host/4e62bfd7-d984-43d0-acce-f55a8994a285/jDW7hdLTzh.json"
                              style="width: 50px;height: 50px"
                              autoplay
                              loop
                            ></dotlottie-wc>
                        </div>
                        <h3 class="text-base font-bold text-slate-800">Audit Activity Log</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Pantau setiap tindakan yang dilakukan tim secara transparan mulai dari pembuatan order hingga penghapusan data.</p>
                    </div>

                    <!-- Fitur 4 -->
                    <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow space-y-3">
                        <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold overflow-hidden">
                            <dotlottie-wc
                              src="https://lottie.host/274f919d-2a25-4202-ba65-e72a2f49f426/ctMMaspGVM.json"
                              style="width: 50px;height: 50px"
                              autoplay
                              loop
                            ></dotlottie-wc>
                        </div>
                        <h3 class="text-base font-bold text-slate-800">Laporan & Ekspor PDF</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Filter laporan berdasarkan Tanggal, Bulan, Tahun, Status, dan Layanan lalu unduh rekap data dengan mudah.</p>
                    </div>
                </div>
            </div>

            <!-- Workflow Section (Cara Kerja) -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div id="carakerja" class="mt-28 py-16 bg-white rounded-3xl border border-slate-200 px-6 lg:px-12 shadow-sm">
                    <div class="text-center max-w-2xl mx-auto mb-16 space-y-3">
                        <span class="text-xs font-bold text-emerald-700 bg-emerald-100 px-3 py-1 rounded-full uppercase tracking-wider">Langkah Mudah</span>
                        <h2 class="text-3xl font-black text-slate-900 tracking-tight">Bagaimana StreamDash Bekerja?</h2>
                        <p class="text-sm text-slate-500">Mulai operasional bisnis live streaming dan joki Anda hanya dalam 3 langkah sederhana.</p>
                    </div>

                    <div class="grid md:grid-cols-3 gap-8">
                        <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 space-y-3">
                            <div class="w-10 h-10 rounded-xl bg-brand-primary text-white flex items-center justify-center font-black text-sm">1</div>
                            <h3 class="text-base font-bold text-slate-900">Daftar & Buat Workspace</h3>
                            <p class="text-xs text-slate-500 leading-relaxed">Registrasikan akun Anda. Akun pertama otomatis menjadi Owner dan sistem langsung menyiapkan workspace eksklusif.</p>
                        </div>
                        <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 space-y-3">
                            <div class="w-10 h-10 rounded-xl bg-brand-primary text-white flex items-center justify-center font-black text-sm">2</div>
                            <h3 class="text-base font-bold text-slate-900">Atur Layanan & Tim</h3>
                            <p class="text-xs text-slate-500 leading-relaxed">Buat daftar layanan (VIP, Album, Joki Mabar, dll) beserta harganya, lalu tambahkan akun moderator untuk staf Anda.</p>
                        </div>
                        <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 space-y-3">
                            <div class="w-10 h-10 rounded-xl bg-brand-primary text-white flex items-center justify-center font-black text-sm">3</div>
                            <h3 class="text-base font-bold text-slate-900">Kelola Order & Pantau</h3>
                            <p class="text-xs text-slate-500 leading-relaxed">Input pesanan masuk, pantau badge order pending, lihat statistik pendapatan harian/bulanan, dan unduh laporan.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Role Comparison Section -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div id="peran" class="mt-28">
                    <div class="text-center max-w-2xl mx-auto mb-16 space-y-3">
                        <span class="text-xs font-bold text-emerald-700 bg-emerald-100 px-3 py-1 rounded-full uppercase tracking-wider">Keamanan & Kontrol</span>
                        <h2 class="text-3xl font-black text-slate-900 tracking-tight">Pembagian Hak Akses Peran</h2>
                        <p class="text-sm text-slate-500">Pemisahan wewenang yang jelas antara pemilik workspace dan staf operasional.</p>
                    </div>

                    <div class="grid md:grid-cols-2 gap-8">
                        <!-- Owner Card -->
                        <div class="p-8 rounded-3xl bg-white border border-slate-200 text-slate-800 shadow-sm space-y-6">
                            <div class="flex items-center space-x-3">
                                <dotlottie-wc
  src="https://lottie.host/fa5e87dd-bd9d-4165-911b-f2c476c47f39/hQxgNCyQkk.json"
  style="width: 150px;height: 150px"
  autoplay
  loop
></dotlottie-wc>
                                <div>
                                    <h3 class="text-xl font-extrabold text-emerald-800">Owner (Streamer)</h3>
                                    <span class="text-xs text-emerald-800 uppercase tracking-widest font-semibold">Full Control</span>
                                </div>
                            </div>
                            <ul class="space-y-3 text-xs text-emerald-800/90 font-medium">
                                <li class="flex items-center space-x-2"><span>✅</span> <span>Akses penuh Dashboard & Pengaturan Workspace</span></li>
                                <li class="flex items-center space-x-2"><span>✅</span> <span>Kelola Layanan (Tambah, Ubah Harga, Aktif/Nonaktif)</span></li>
                                <li class="flex items-center space-x-2"><span>✅</span> <span>Kelola Moderator (Tambah, Reset Password, Hapus)</span></li>
                                <li class="flex items-center space-x-2"><span>✅</span> <span>Hak akses menghapus order & melihat audit log aktivitas</span></li>
                            </ul>
                        </div>

                        <!-- Moderator Card -->
                        <div class="p-8 rounded-3xl bg-white border border-slate-200 text-slate-800 shadow-sm space-y-6">
                            <div class="flex items-center space-x-3">
                                <dotlottie-wc
  src="https://lottie.host/f64fe0a7-bd89-48ac-b22d-bbebdcecaa27/g88h1ebRla.json"
  style="width: 150px;height: 150px"
  autoplay
  loop
></dotlottie-wc>
                                <div>
                                    <h3 class="text-xl font-extrabold text-emerald-800">Moderator</h3>
                                    <span class="text-xs text-emerald-800 uppercase tracking-widest font-semibold">Operational Staff</span>
                                </div>
                            </div>
                            <ul class="space-y-3 text-xs text-slate-600 font-medium">
                                <li class="flex items-center space-x-2"><span>✅</span> <span>Dashboard operasional & Tambah / Edit Order</span></li>
                                <li class="flex items-center space-x-2"><span>✅</span> <span>Memperbarui Status Order (Pending / Diproses / Selesai / Cancel)</span></li>
                                <li class="flex items-center space-x-2"><span>✅</span> <span>Melihat Laporan workspace</span></li>
                                <li class="flex items-center space-x-2 text-rose-600 font-bold"><span>❌</span> <span>Tidak bisa kelola moderator, ubah harga, atau akses data lain</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div id="faq" class="mt-28">
                    <div class="text-center mb-16 space-y-3">
                        <span class="text-xs font-bold text-emerald-700 bg-emerald-100 px-3 py-1 rounded-full uppercase tracking-wider">Informasi Umum</span>
                        <h2 class="text-3xl font-black text-slate-900 tracking-tight">Pertanyaan yang Sering Diajukan</h2>
                    </div>

                    <div class="space-y-4">
                        <details class="group bg-white p-6 rounded-2xl border border-slate-200 shadow-sm cursor-pointer">
                            <summary class="font-bold text-sm text-slate-800 flex justify-between items-center">
                                Apakah data order saya aman dari workspace lain?
                                <span class="transition group-open:rotate-180">▼</span>
                            </summary>
                            <p class="mt-3 text-xs text-slate-600 leading-relaxed">
                                Sangat aman. Setiap workspace diisolasi secara ketat di tingkat database. Data order, laporan, dan layanan workspace Anda tidak akan pernah bisa dilihat oleh streamer atau workspace lain.
                            </p>
                        </details>

                        <details class="group bg-white p-6 rounded-2xl border border-slate-200 shadow-sm cursor-pointer">
                            <summary class="font-bold text-sm text-slate-800 flex justify-between items-center">
                                Bisakah moderator mengubah harga layanan yang sudah ditetapkan owner?
                                <span class="transition group-open:rotate-180">▼</span>
                            </summary>
                            <p class="mt-3 text-xs text-slate-600 leading-relaxed">
                                Tidak bisa. Manajemen layanan dan perubahan harga merupakan hak istimewa (privilege) eksklusif yang hanya dimiliki oleh akun dengan role Owner.
                            </p>
                        </details>

                        <details class="group bg-white p-6 rounded-2xl border border-slate-200 shadow-sm cursor-pointer">
                            <summary class="font-bold text-sm text-slate-800 flex justify-between items-center">
                                Bagaimana cara kerja sistem notifikasi order pending?
                                <span class="transition group-open:rotate-180">▼</span>
                            </summary>
                            <p class="mt-3 text-xs text-slate-600 leading-relaxed">
                                Sistem secara otomatis menghitung pesanan dengan status 'pending' di database Anda dan menampilkan badge angka merah menyala pada menu Orders di sidebar secara real-time.
                            </p>
                        </details>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer Landing Page -->
    <footer class="bg-white border-t border-slate-200 py-6 text-xs text-slate-500 mt-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center space-x-2">
                <span class="font-bold text-brand-primary">STREAMDASH</span>
                <span>&copy; <?= date('Y') ?> All rights reserved.</span>
            </div>
        </div>
    </footer>
</body>
</html>