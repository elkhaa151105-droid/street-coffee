# Street Coffee POS ☕

**Street Coffee POS** adalah aplikasi kasir (Point of Sale) dan manajemen operasional terintegrasi untuk bisnis kedai kopi (F&B) satu gerai. Dibangun menggunakan arsitektur **PHP Native MVC**, database relasional **MySQL / MariaDB via PDO Prepared Statements**, tampilan antarmuka responsif **Bootstrap 5 & JavaScript AJAX**, serta fitur **Progressive Web App (PWA)** dengan kemampuan caching dan halaman offline fallback.

---

## 🌟 Fitur Utama

### 1. Autentikasi & Otorisasi Berbasis Peran
- **Owner**: Akses penuh ke dashboard analitik, master menu/produk, bahan baku, formula resep & HPP, persediaan, pembelian (PO), pengeluaran, seluruh laporan finansial, manajemen pengguna, konfigurasi toko, dan audit log.
- **Kasir**: Akses dashboard operasional terbatas, buka/tutup shift kas dengan modal awal, layar POS, transaksi pembayaran tunai & QRIS manual, cetak struk thermal, dan riwayat transaksi shift berjalan.
- **Keamanan**: Proteksi CSRF (Cross-Site Request Forgery), pencegahan Session Fixation via `session_regenerate_id()`, `password_hash()` (Bcrypt), proteksi SQL Injection dengan 100% PDO Prepared Statements, serta pencatatan jejak audit (Audit Logs).

### 2. Layar Kasir / Point of Sale (POS)
- Filter kategori menu cepat berbentuk pill & live search pencarian nama menu atau SKU.
- Grid menu responsif dengan foto produk, badge status ketersediaan, dan indikator varian.
- Modal pemilihan varian (misal: *Hot 8oz*, *Iced 12oz*, *Large 14oz*) beserta catatan khusus (*less sugar*, *extra ice*).
- Keranjang belanja interaktif dengan penyesuaian kuantitas instan, input diskon (Rp), dan nama pelanggan.
- **Transaksi Atomik (Database Locking)**:
  - Validasi wajib shift aktif sebelum transaksi.
  - Kunci baris (*Row Locking `FOR UPDATE`*) untuk mencegah *race condition* stok.
  - Verifikasi ketersediaan stok fisik bahan baku sesuai resep dan produk kemasan jadi.
  - Penolakan transaksi jika stok tidak mencukupi atau pembayaran tunai kurang.
  - Mekanisme **Idempotency Key** unik untuk mencegah transaksi ganda akibat klik berulang.
  - Snapshot harga jual dan HPP resep pada setiap baris penjualan.
  - Pengurangan stok otomatis dan pencatatan mutasi (*stock movement*).
- **Pembayaran Fleksibel**:
  - **Tunai**: Tombol pecahan uang cepat (*+Rp 20.000*, *+Rp 50.000*, *+Rp 100.000*, *Uang Pas*), live hitung kembalian.
  - **QRIS Manual**: Tampilan informasi merchant NMID, input referensi transaksi RRN, dan konfirmasi verifikasi kasir.
- **Struk Thermal**:
  - Format siap cetak untuk ukuran printer thermal **58 mm** dan **80 mm**.
  - Dapat dicetak ulang kapan saja melalui riwayat transaksi atau URL `/receipt/{id}`.
- **Fitur Pembatalan Transaksi (Void)**:
  - Pembatalan transaksi lunas dengan pencatatan alasan dan persetujuan.
  - Pembalikan saldo stok bahan baku secara otomatis (*movement_type = void_return*).
  - Penyesuaian uang kas yang diharapkan pada shift terkait.

### 3. Manajemen Resep & Perhitungan HPP Otomatis
- Formula resep per varian produk minuman (misal: *Es Kopi Susu Aren* = 18g Biji Kopi + 120ml Susu Segar + 25ml Gula Aren + 1 pcs Cup 12oz + 1 pcs Sedotan + 100g Es Batu).
- Perhitungan otomatis Harga Pokok Produksi (HPP) berdasarkan biaya satuan bahan baku.
- Analisis margin keuntungan per cup secara live.

### 4. Persediaan (Inventory) & Pembelian (Purchasing)
- **Master Bahan Baku**: Pengelompokan kategori (Biji Kopi, Dairy, Sirup, Packaging, Es) dengan satuan standar konsisten (`gram`, `ml`, `pcs`).
- **Peringatan Stok Menipis**: Deteksi otomatis bahan yang saldonya berada di bawah batas minimum (*min_stock*).
- **Pembelian Bahan (PO)**: Pembuatan dokumen pemesanan ke pemasok dengan multi-item dan status *draft*. Konfirmasi penerimaan fisik menambah saldo stok dan memperbarui *moving average unit cost*.
- **Stok Opname & Penyesuaian**: Pencatatan rekonsiliasi fisik vs sistem atau pencatatan barang rusak/tumpah (*waste*) dengan alasan wajib.
- **Valuasi Aset Persediaan**: Total nilai uang persediaan dihitung dari `saldo * unit_cost`.

### 5. Shift Kas & Biaya Operasional
- **Buka Shift**: Input modal kas awal laci kasir.
- **Tutup Shift**: Input hitung fisik uang di laci kas. Rumus otomatis: `Kas Diharapkan = Modal Awal + Penjualan Tunai + Kas Masuk - Pengeluaran Laci`. Deteksi otomatis selisih kas lebih/kurang.
- **Pencatatan Biaya**: Listrik & Air, Es Batu, Transportasi, Sewa, Perawatan Mesin, dsb. Pilihan sumber dana: *Laci Kasir* (memotong kas shift) atau *Rekening Bank*.

### 6. Laporan Keuangan & Ekspor Data
- **Dashboard Owner**: Omzet, Transaksi, Rata-rata Basket, Total Menu, HPP Penjualan, Laba Kotor, Pengeluaran, Estimasi Laba Bersih, Grafik Tren Penjualan 7 Hari (Chart.js), Distribusi Pembayaran, dan Menu Terlaris.
- **Laporan Penjualan**: Filter rentang tanggal, kasir, metode pembayaran, dan status lunas/batal. Ekspor CSV.
- **Laporan Persediaan**: Posisi saldo, status stok kritis, dan valuasi aset. Ekspor CSV.
- **Laporan Laba Rugi (Income Statement)**: Format akuntansi formal: Penjualan Bersih - HPP Penjualan = Laba Kotor. Laba Kotor - Biaya Operasional = Laba Bersih. Ekspor CSV.

### 7. Progressive Web App (PWA) & Multi-Perangkat
- `manifest.json` dan `service-worker.js` terpasang.
- Dapat diinstal sebagai aplikasi mandiri (*standalone*) di Google Chrome, Edge, Android, maupun iOS.
- Caching aset statis (CSS, JS, Ikon) dan halaman fallback offline yang informatif jika sambungan internet terputus.

---

## 🏗️ Struktur Proyek

```text
street-coffee/
├── app/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── PosController.php
│   │   ├── CategoryController.php
│   │   ├── ProductController.php
│   │   ├── IngredientController.php
│   │   ├── RecipeController.php
│   │   ├── SupplierController.php
│   │   ├── PurchaseController.php
│   │   ├── InventoryController.php
│   │   ├── ShiftController.php
│   │   ├── ExpenseController.php
│   │   ├── ReportsController.php
│   │   ├── UserController.php
│   │   ├── SettingController.php
│   │   └── AuditLogController.php
│   ├── Core/
│   │   ├── Auth.php
│   │   ├── Controller.php
│   │   ├── Database.php
│   │   ├── Env.php
│   │   ├── Model.php
│   │   ├── Request.php
│   │   ├── Response.php
│   │   ├── Router.php
│   │   ├── Session.php
│   │   └── View.php
│   ├── Middleware/
│   │   ├── AuthMiddleware.php
│   │   ├── OwnerMiddleware.php
│   │   └── CsrfMiddleware.php
│   ├── Models/
│   │   ├── AuditLog.php
│   │   ├── Category.php
│   │   ├── Expense.php
│   │   ├── Ingredient.php
│   │   ├── Product.php
│   │   ├── ProductVariant.php
│   │   ├── Purchase.php
│   │   ├── Recipe.php
│   │   ├── Sale.php
│   │   ├── Setting.php
│   │   ├── Shift.php
│   │   ├── StockMovement.php
│   │   ├── Supplier.php
│   │   └── User.php
│   ├── Services/
│   │   └── SaleService.php
│   ├── Validators/
│   │   └── Validator.php
│   └── Views/
│       ├── layouts/ (main.php, auth.php)
│       ├── auth/ (login.php)
│       ├── dashboard/ (owner.php, kasir.php, 404.php)
│       ├── pos/ (index.php, receipt.php)
│       ├── categories/ (index.php)
│       ├── products/ (index.php, create.php, edit.php)
│       ├── ingredients/ (index.php)
│       ├── recipes/ (index.php, edit.php)
│       ├── suppliers/ (index.php)
│       ├── purchases/ (index.php, create.php, show.php)
│       ├── inventory/ (index.php)
│       ├── shifts/ (index.php, open.php, close.php)
│       ├── expenses/ (index.php)
│       ├── reports/ (sales.php, inventory.php, finance.php)
│       ├── users/ (index.php)
│       ├── settings/ (index.php)
│       └── audit/ (index.php)
├── config/
│   ├── app.php
│   └── database.php
├── database/
│   ├── backup.php
│   ├── schema.sql
│   └── seeders/
│       └── demo_seeder.sql
├── public/
│   ├── .htaccess
│   ├── index.php (Front Controller)
│   ├── manifest.json
│   ├── offline.html
│   ├── service-worker.js
│   ├── assets/
│   │   ├── css/style.css
│   │   ├── js/app.js
│   │   └── icons/ (icon-192.png, icon-512.png)
│   └── uploads/products/
├── storage/
│   ├── backups/
│   ├── logs/
│   └── receipts/
├── tests/
│   └── run_tests.php
├── .env
├── .env.example
├── .htaccess
└── README.md
```

---

## ⚙️ Persyaratan Sistem

- **PHP**: Versi 8.2 atau lebih baru.
- **Ekstensi PHP**: `pdo`, `pdo_mysql`, `mbstring`, `json`, `fileinfo`.
- **Database**: MySQL 5.7+ / MariaDB 10.4+.
- **Web Server**: Apache (XAMPP) dengan modul `mod_rewrite` aktif, atau PHP Built-in Web Server.
- **Browser**: Google Chrome, Mozilla Firefox, Microsoft Edge, atau Safari modern.

---

## 🚀 Panduan Instalasi & Menjalankan Aplikasi

### Opsi A: Menggunakan PHP Built-in Web Server (Paling Cepat)

1. **Pastikan MySQL / MariaDB Berjalan** (misalnya aktifkan MySQL di panel XAMPP).
2. **Import Database & Seeder**:
   Buka terminal PowerShell / Command Prompt dan jalankan:
   ```powershell
   & "C:\xampp\mysql\bin\mysql.exe" -u root -e "source C:/Users/ASUS/.gemini/antigravity/scratch/street-coffee/database/schema.sql; source C:/Users/ASUS/.gemini/antigravity/scratch/street-coffee/database/seeders/demo_seeder.sql;"
   ```
3. **Konfigurasi File `.env`**:
   Pastikan file `.env` di direktori proyek memiliki kredensial database Anda:
   ```env
   APP_NAME="Street Coffee POS"
   APP_ENV=development
   APP_DEBUG=true
   APP_URL=http://localhost:8000

   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=street_coffee
   DB_USERNAME=root
   DB_PASSWORD=

   TIMEZONE=Asia/Jakarta
   ```
4. **Jalankan Web Server**:
   ```powershell
   cd "C:\Users\ASUS\.gemini\antigravity\scratch\street-coffee"
   php -S localhost:8000 -t public
   ```
5. **Buka Aplikasi di Browser**:
   Buka URL: [http://localhost:8000](http://localhost:8000)

---

### Opsi B: Menggunakan XAMPP Apache

1. Salin atau buat direktori virtual host / symlink proyek ke folder `htdocs` XAMPP:
   ```powershell
   New-Item -ItemType SymbolicLink -Path "C:\xampp\htdocs\street-coffee" -Target "C:\Users\ASUS\.gemini\antigravity\scratch\street-coffee"
   ```
2. Pastikan service **Apache** dan **MySQL** aktif pada XAMPP Control Panel.
3. Buka URL: [http://localhost/street-coffee/public/](http://localhost/street-coffee/public/)

---

## 🔑 Kredensial Akun Bawaan (Demo Seeder)

| Peran (Role) | Username | Password | Deskripsi Akses |
|---|---|---|---|
| **Owner** | `owner` | `owner123` | Akses penuh ke seluruh menu, resep, laporan finansial, dan audit |
| **Kasir** | `kasir` | `kasir123` | Akses operasional shift, transaksi kasir, dan struk |

---

## 🧪 Menjalankan Pengujian Otomatis (22 Skenario)

Aplikasi dilengkapi dengan rangkaian pengujian unit dan integrasi otomatis yang memvalidasi seluruh 22 skenario bisnis wajib.

Jalankan pengujian melalui terminal:
```powershell
cd "C:\Users\ASUS\.gemini\antigravity\scratch\street-coffee"
php tests/run_tests.php
```

### Hasil Pengujian:
```text
  [PASS] 1. Login valid dan invalid
  [PASS] 2. Pembatasan akses owner dan kasir
  [PASS] 3. CRUD produk dan varian
  [PASS] 4. CRUD bahan baku dan resep
  [PASS] 5. Pembelian bahan menambah stok satu kali
  [PASS] 6. Penjualan minuman mengurangi stok bahan sesuai resep
  [PASS] 7. Penjualan produk kemasan mengurangi stok produk jadi
  [PASS] 8. Penolakan transaksi ketika stok tidak cukup
  [PASS] 9. Pembayaran tunai dan perhitungan kembalian
  [PASS] 10. QRIS manual dengan konfirmasi kasir
  [PASS] 11. Penolakan pembayaran kurang
  [PASS] 12. Pencegahan transaksi ganda (Idempotency)
  [PASS] 13. Rollback saat penyimpanan gagal
  [PASS] 14. Pembatalan dan pembalikan stok (Void)
  [PASS] 15. Perhitungan omzet, HPP, laba kotor, dan pengeluaran
  [PASS] 16. Penutupan shift dan perhitungan selisih kas
  [PASS] 17. Filter tanggal dan laporan kosong
  [PASS] 18. Validasi upload gambar
  [PASS] 19. Proteksi CSRF dan SQL injection
  [PASS] 20. Responsivitas di HP dan desktop
  [PASS] 21. Instalasi PWA (manifest, service-worker, offline fallback)
  [PASS] 22. Backup dan pemulihan database

=================================================================
HASIL PENGUJIAN OTOMATIS STREET COFFEE POS
=================================================================
Total Pengujian : 22
Berhasil (PASS) : 22
Gagal    (FAIL) : 0
=================================================================
STATUS: SELURUH 22 SKENARIO PENGUJIAN BERHASIL 100%!
```

---

## 💾 Panduan Backup & Pemulihan Database

Aplikasi menyediakan script backup database mandiri di `database/backup.php`:

### 1. Membuat Backup:
```powershell
php database/backup.php backup
```
File backup SQL akan tersimpan di direktori `storage/backups/backup_YYYYMMDD_HHMMSS.sql`.

### 2. Memulihkan (Restore) Database:
```powershell
php database/backup.php restore storage/backups/backup_YYYYMMDD_HHMMSS.sql
```

---

## 🛠️ Pemecahan Masalah (Troubleshooting)

1. **Error: Database Connection Failed**
   - Periksa apakah service MySQL / MariaDB pada XAMPP sudah berjalan di port 3306.
   - Periksa konfigurasi nama database, user, dan password pada file `.env`.
2. **Error 404 pada Halaman Subfolder Apache**
   - Pastikan modul `mod_rewrite` Apache aktif di file `httpd.conf` (`LoadModule rewrite_module modules/mod_rewrite.so`).
   - Pastikan direktif `AllowOverride All` diaktifkan pada konfigurasi direktori Apache.
3. **Kasir Tidak Dapat Bertransaksi**
   - Kasir wajib membuka shift terlebih dahulu melalui menu **Shift Kas > Buka Shift** dan memasukkan modal kas awal.
4. **Transaksi Ditolak: Stok Tidak Mencukupi**
   - Periksa saldo stok bahan baku di menu **Master Bahan Baku** atau **Stok & Penyesuaian**. Lakukan pencatatan penerimaan barang di menu **Pembelian Bahan (PO)** atau penyesuaian stok opname.

---

## 📋 Batasan Sistem & Rencana Pengembangan

- **Mode Offline PWA**: PWA saat ini meng-cache seluruh antarmuka dan aset statis, serta menampilkan halaman peringatan offline informatif jika koneksi terputus. Transaksi kasir sengaja dibatasi membutuhkan koneksi server online demi menjaga konsistensi transaksi atomik, penghitungan uang kas, dan penguncian stok database relasional.
- **Printer Thermal**: Didukung melalui browser print dialog bawaan dengan styling thermal 58mm/80mm tanpa driver proprietary. Integrasi direct ESC/POS Bluetooth raw socket dapat ditambahkan sebagai modul pelengkap di masa mendatang.
- **Pajak & Pembukuan Lanjutan**: Laporan laba rugi menghitung laba operasional bersih (*EBIT*). Pajak penghasilan final (PPh UMKM / PB1 Restoran) dan penyusutan aset mesin kopi dapat disesuaikan pada konfigurasi toko.

---

*Street Coffee POS — Dikembangkan untuk operasional kedai kopi yang handal, cepat, dan transparan.*
