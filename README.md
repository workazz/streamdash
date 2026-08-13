
Pastikan juga pengaturan `base_url` pada `config/app.php` sesuai dengan direktori web server Anda:

```php
// config/app.php
define('BASE_URL', 'http://localhost/streamdash/');
```

### 5. Jalankan Aplikasi
Letakkan folder project di direktori publik server lokal Anda (`htdocs` pada XAMPP atau `www` pada Laragon), kemudian akses melalui peramban web:

```text
http://localhost/streamdash
```

---

## 🗄️ Skema Database Utama

```text
  +------------------+         +------------------+
  |    WORKSPACES    | 1     N |      USERS       |
  +------------------+---------+------------------+
  | id (PK)          |         | id (PK)          |
  | name             |         | workspace_id(FK) |
  | logo             |         | username         |
  | theme            |         | password         |
  +------------------+         | role             |
           | 1                 +------------------+
           |                            | 1
           | N                          | N
  +------------------+         +------------------+
  |     PRODUCTS     |         |  ACTIVITY_LOGS   |
  +------------------+         +------------------+
  | id (PK)          |         | id (PK)          |
  | workspace_id(FK) |         | workspace_id(FK) |
  | name             |         | user_id (FK)     |
  | price            |         | action           |
  | hpp              |         | created_at       |
  | stock            |         +------------------+
  +------------------+
           | 1
           | N
  +------------------+         +------------------+
  |   ORDER_ITEMS    | N     1 |      ORDERS      |
  +------------------+---------+------------------+
  | id (PK)          |         | id (PK)          |
  | order_id (FK)    |         | workspace_id(FK) |
  | product_id (FK)  |         | customer_name    |
  | quantity         |         | platform         |
  | price            |         | status           |
  +------------------+         +------------------+
```

---

## 🛡️ Keamanan & Praktik Terbaik

Aplikasi ini dibangun dengan standar keamanan teruji:

1. **Anti Cross-Site Request Forgery (CSRF)**:
   Setiap permintaan `POST` memvalidasi CSRF Token unik yang dihasilkan per sesi:
   ```php
   <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
   ```
2. **Pencegahan Cross-Site Scripting (XSS)**:
   Seluruh data variabel yang ditampilkan ke HTML di-escape menggunakan fungsi pembantu:
   ```php
   function e($string) {
       return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
   }
   ```
3. **Prepared Statements (PDO)**:
   Menggunakan parameter terikat (*bound parameters*) untuk mencegah injeksi SQL.

---

## 🔄 Alur Kerja Git & Push ke GitHub

Untuk melakukan pembaruan kode ke repository GitHub:

```bash
# 1. Cek status perubahan
git status

# 2. Tambahkan semua file yang diperbarui
git add .

# 3. Buat commit dengan pesan yang deskriptif
git commit -m "feat: tambahkan fitur manajemen produk dan perhitungan HPP"

# 4. Push perubahan ke repository utama
git push -u origin main
```

---

## 👨‍💻 Pengembang

* **Nabil Ridho Pratama** ([@workazz](https://github.com/workazz))
* **Repository**: [github.com/workazz/streamdash](https://github.com/workazz/streamdash)

---

## 📜 Lisensi

Proyek ini didistribusikan di bawah lisensi **MIT License**. Lihat file `LICENSE` untuk informasi lebih lanjut.
