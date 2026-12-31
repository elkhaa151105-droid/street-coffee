# Panduan Pengguna (User Guide) Street Coffee POS

Panduan ini menjelaskan cara menggunakan aplikasi **Street Coffee POS** untuk operasional harian gerai kopi, mulai dari masuk ke sistem, membuka shift kasir, melayani transaksi, mengelola stok dan resep, hingga membaca laporan keuangan.

---

## 1. Memulai & Masuk ke Sistem

### 1.1 Mengakses Aplikasi
1. Pastikan web server lokal dan database MySQL berjalan.
2. Buka browser modern (Google Chrome, Microsoft Edge, Safari, atau Firefox) lalu kunjungi alamat aplikasi, misalnya `http://localhost:8000`.
3. Halaman **Login** (`/login`) akan tampil.

### 1.2 Akun Bawaan (Demo Seeder)
| Peran (Role) | Username | Password | Nama Tampilan | Ruang Lingkup Akses |
|---|---|---|---|---|
| **Owner** | `owner` | `owner123` | Budi Santoso (Owner) | Seluruh modul operasional, master data, stok, pembelian, laporan, pengguna, pengaturan, dan audit log. |
| **Kasir** | `kasir` | `kasir123` | Siti Rahma (Kasir 1) | Dashboard kasir, buka/tutup shift, layar POS, cetak struk, dan pencatatan pengeluaran. |

Pada layar login tersedia panel **Akun Demo Cepat** untuk mengisi username dan password demo secara otomatis, serta tombol ikon mata di sisi kanan kolom password untuk menampilkan atau menyembunyikan teks password.

> **Catatan Keamanan:** Segera ganti atau nonaktifkan akun demo dan buat akun baru melalui menu **Pengguna Kasir** (`/users`) sebelum digunakan di lingkungan operasional nyata.

### 1.3 Menginstal sebagai Aplikasi (PWA)
1. Buka aplikasi melalui Chrome/Edge di desktop atau Android, atau Safari di iOS.
2. Buka menu samping (di HP, ketuk tombol **Menu** / **Akun** di pojok kanan bawah), lalu klik **Install Aplikasi PWA**.
3. Di iPhone/iPad (Safari), ketuk tombol **Bagikan (Share)** pada browser lalu pilih **Tambah ke Layar Utama (Add to Home Screen)**.
4. Jika koneksi internet terputus, aplikasi menampilkan spanduk peringatan offline di bagian atas layar. Transaksi penjualan tetap memerlukan koneksi ke server agar penguncian stok dan kas tercatat aman.

---

## 2. Navigasi & Perbedaan Peran

### 2.1 Tampilan Desktop & Tablet Lebar
- **Sidebar Kiri:** Menampilkan seluruh kelompok menu sesuai peran pengguna, tombol **Install Aplikasi PWA** (jika tersedia), nama akun aktif, serta tombol **Logout** di bagian bawah.
- **Topbar Atas:** Menampilkan judul halaman aktif, status shift saat ini (`Shift Terbuka #...` atau `Belum Buka Shift`), dan tanggal berjalan.

### 2.2 Tampilan HP / Layar Sempit (`< 992px`)
- **Bilah Navigasi Bawah:** Memberi akses cepat satu ketukan ke **POS**, **Dashboard**, **Shift**, **Biaya**, dan tombol **Menu** (untuk Owner) atau **Akun** (untuk Kasir).
- **Menu Sheet Layar Penuh:** Ketuk **Menu** / **Akun** di pojok kanan bawah untuk membuka panel navigasi lengkap, tombol install PWA, dan tombol keluar akun.

---

## 3. Panduan Operasional Kasir (Harian)

### 3.1 Membuka Shift Kas (`/shifts/open`)
Kasir **wajib** membuka shift sebelum bisa memproses transaksi di layar POS.
1. Dari Dashboard Kasir atau status **Belum Buka Shift** di topbar, klik **Buka Shift Baru Sekarang** (atau buka menu **Shift Kas** > **Buka Shift**).
2. Hitung uang tunai fisik yang ada di laci kasir sebagai modal kembalian awal.
3. Isi kolom **Modal Kas Awal di Laci (Rp)** (misalnya `200000`) dan tambahkan catatan bila perlu.
4. Klik **Buka Shift & Mulai Transaksi**. Sistem akan mengarahkan Anda langsung ke layar **Kasir / POS**.

### 3.2 Melayani Transaksi di Layar Kasir / POS (`/pos`)

#### A. Memilih Menu & Varian
1. Gunakan **kolom pencarian** untuk mencari berdasarkan nama menu atau SKU, atau ketuk **pill kategori** (`Semua Menu`, `Espresso Based`, `Coffee Milk`, dll.) untuk menyaring daftar produk.
2. Ketuk kartu produk yang ingin dipesan:
   - **Produk Kemasan (`packaged`):** Langsung masuk ke keranjang selama stok lebih dari `0`. Kartu yang habis bertanda `Habis` dan tidak dapat ditambahkan.
   - **Produk Racikan (`recipe`) dengan 1 varian:** Langsung masuk ke keranjang.
   - **Produk Racikan dengan beberapa varian:** Muncul dialog **Pilih Varian** (misalnya `Hot (8oz)` atau `Iced (12oz)`). Anda dapat mengisi **Catatan Khusus** (contoh: `Less sugar, extra ice`) lalu memilih variannya.

#### B. Mengatur Keranjang Pesanan
1. Di panel **Pesanan Kasir** (di HP, ketuk bar hitam **Keranjang** yang muncul di bawah setelah ada minimal 1 item):
   - Ubah **Nama Pelanggan** jika diperlukan (bawaan: `Pelanggan Umum`).
   - Gunakan tombol `-`, `+`, atau ikon tempat sampah untuk mengubah jumlah atau menghapus item.
   - Isi **Potongan Diskon (Rp)** jika transaksi mendapat diskon nominal.
   - Gunakan tombol **Reset** di header keranjang untuk mengosongkan seluruh pesanan.
2. Klik **Lanjut Pembayaran** ketika pesanan sudah sesuai.

#### C. Pembayaran & Cetak Struk
1. **Tunai (Cash):**
   - Pilih tab **Tunai (Cash)**.
   - Masukkan nominal uang diterima atau gunakan tombol pecahan cepat (**Uang Pas**, **+10rb**, **+20rb**, **+50rb**, **+100rb**).
   - Sistem menghitung **Uang Kembalian** secara otomatis. Jika uang kurang, tombol proses akan nonaktif hingga nominal mencukupi.
2. **QRIS Manual:**
   - Pilih tab **QRIS Manual**.
   - Tunjukkan informasi QRIS gerai (**Nama Merchant** & **NMID**) dan nominal tagihan kepada pelanggan.
   - Setelah pelanggan selesai membayar, isi **Kode Referensi / RRN Pembayaran** (opsional) dan **centang kotak konfirmasi verifikasi pembayaran**.
3. Klik **Selesaikan Transaksi & Cetak**.
4. Sistem memotong stok bahan baku/produk kemasan secara otomatis, menampilkan dialog **Transaksi Berhasil**, dan membuka halaman struk thermal (`/receipt/{id}`). Klik **Cetak Struk Kasir** / **Cetak Struk Sekarang** untuk mencetak ke printer thermal `58 mm` atau `80 mm`.

### 3.3 Mencatat Pengeluaran Operasional (`/expenses`)
1. Buka menu **Pengeluaran** (atau **Biaya** di bilah bawah HP).
2. Klik **Catat Pengeluaran Baru**.
3. Pilih **Kategori** (`Listrik & Air`, `Es Batu Kristal`, `Transport & Logistik`, `Sewa Tempat`, `Peralatan & Perawatan Mesin`, `Kebersihan & Perlengkapan`, atau `Lain-lain`), masukkan nominal (minimal `Rp 500`), tanggal, dan keterangan.
4. Pilih **Sumber Dana**:
   - **Laci Kasir (`cash_drawer`):** Memotong saldo kas yang diharapkan pada shift yang sedang aktif (hanya bisa dipilih jika ada shift aktif).
   - **Rekening Bank (`bank`):** Tidak memengaruhi uang fisik di laci kasir.

### 3.4 Menutup Shift Kas (`/shifts/close`)
1. Di akhir jam kerja, buka **Dashboard** > **Tutup Shift Sekarang** atau menu **Shift Kas** > **Tutup Shift**.
2. Periksa ringkasan shift: Modal Awal, Total Penjualan Tunai, Pengeluaran dari Laci, Penjualan QRIS (Non-Laci), dan **Kas yang Diharapkan di Laci**.
3. Hitung seluruh uang tunai fisik di laci, lalu masukkan pada kolom **Total Uang Tunai Fisik Aktual di Laci (Rp)**.
4. Sistem langsung menampilkan perkiraan selisih kas (seimbang, lebih, atau kurang). Isi catatan jika terdapat selisih.
5. Klik **Konfirmasi & Tutup Shift**. Shift yang sudah ditutup tidak dapat dibuka kembali.

---

## 4. Panduan Owner (Manajemen & Analisis)

### 4.1 Dashboard Owner (`/dashboard`)
- Menampilkan ringkasan **Omzet Penjualan**, **HPP Bahan Terjual**, **Laba Kotor**, **Estimasi Laba Bersih**, rata-rata basket, total biaya operasional, pembelian bahan, serta jumlah **Bahan Stok Kritis** (mencakup bahan baku dan produk kemasan menipis).
- Gunakan **Filter Tanggal** (`Dari Tanggal` dan `Sampai Tanggal`) di kanan atas untuk melihat performa periode tertentu.
- Grafik menampilkan **Tren Omzet 7 Hari Terakhir** dan **Distribusi Metode Pembayaran**, diikuti tabel **Menu Terlaris** dan **Peringatan Stok Menipis** (dengan pintasan **Order** untuk membuat PO pembelian).

### 4.2 Master Data Menu, Bahan & Resep

Urutan yang disarankan saat menambahkan menu baru di Street Coffee POS adalah: **siapkan kategori & bahan baku -> buat produk & varian -> atur formula resep (khusus menu racikan)**.

#### A. Menyiapkan Kategori Menu (`/categories`)
1. Buka menu **Kategori Menu** lalu klik **Tambah Kategori**.
2. Isi **Nama Kategori** (misalnya `Signature Drink`), **Deskripsi** (opsional), dan pastikan sakelar **Status Aktif** menyala.
3. Klik **Simpan Kategori**. Hanya kategori berstatus aktif yang muncul di filter layar POS dan form tambah produk.
4. Kategori yang masih memiliki produk tidak dapat dihapus; matikan sakelar **Status Aktif** melalui tombol **Edit** jika kategori ingin disembunyikan sementara.

#### B. Menyiapkan Bahan Baku (`/ingredients`) *(Khusus Menu Racikan)*
Jika menu baru membutuhkan bahan yang belum terdaftar (misalnya sirup atau cup baru):
1. Buka menu **Bahan Baku** lalu klik **Tambah Bahan Baku**.
2. Isi:
   - **Kode:** kode unik bahan (contoh: `ING-014`, otomatis diubah ke huruf besar).
   - **Nama Bahan:** nama bahan baku (contoh: `Sirup Hazelnut`).
   - **Kategori:** kelompok bahan (`Biji Kopi`, `Dairy`, `Sirup`, `Packaging`, `Es`, dll.).
   - **Satuan Standar:** pilih `gram` (biji/bubuk/es), `ml` (susu/sirup/cairan), atau `pcs` (cup/tutup/sedotan).
   - **HPP Satuan (Rp / Satuan):** harga modal per 1 gram, 1 ml, atau 1 pcs.
   - **Batas Minimum Peringatan:** batas saldo untuk memicu peringatan stok menipis.
   - **Saldo Stok Awal Saat Ini:** jika diisi lebih dari `0`, sistem otomatis mencatat mutasi `initial`.
3. Klik **Simpan Bahan**.

#### C. Menambahkan Produk / Menu Baru (`/products/create`)
1. Buka menu **Produk & Varian** (`/products`), lalu klik **Tambah Menu / Produk**.
2. Lengkapi informasi dasar produk:
   - **Kode SKU:** kode unik produk (minimal 2 karakter, contoh: `PRD-HZN`, otomatis huruf besar).
   - **Nama Produk:** nama menu yang tampil di layar kasir dan struk (contoh: `Hazelnut Latte`).
   - **Kategori Menu:** pilih kategori aktif yang sesuai.
   - **Tipe Produk:** pilih salah satu dari dua tipe berikut:
     1. **Racikan Resep (`recipe`):** stok berkurang otomatis berdasarkan pemakaian bahan baku pada resep saat menu terjual.
     2. **Produk Kemasan / Jadi (`packaged`):** produk ritel siap jual (misalnya air mineral atau kopi botol) yang stoknya dihitung langsung per unit (`pcs`).
   - **Deskripsi Singkat:** keterangan komposisi atau catatan rasa (opsional).
   - **Harga Dasar (Rp):** harga dasar menu (kelipatan 500 atau sesuai kebutuhan).
   - **Foto Produk (Opsional):** unggah gambar format **JPEG, PNG, atau WEBP** dengan ukuran maksimal **2 MB**.
3. Lengkapi bagian khusus sesuai **Tipe Produk** yang dipilih:
   - **Jika memilih `Racikan Resep`**, isi bagian **Varian Ukuran / Suhu**:
     - Secara bawaan sudah tersedia satu baris varian (`Regular`). Anda dapat mengganti namanya (misal `Hot (8oz)`) dan mengisi **Harga Jual (Rp)** khusus varian tersebut (jika harga jual dikosongkan, sistem memakai nilai **Harga Dasar**).
     - Klik **Tambah Varian** untuk menambahkan varian lain (misal `Iced (12oz)` dengan harga berbeda), atau klik tombol `X` untuk menghapus baris varian tambahan.
     - Jika tidak ada nama varian yang diisi, sistem otomatis membuatkan satu varian default bernama `Regular`.
   - **Jika memilih `Produk Kemasan / Jadi`**, isi bagian **Pengaturan Stok Produk Kemasan**:
     - **Stok Awal (Unit):** jumlah stok fisik siap jual saat ini.
     - **Stok Minimum Peringatan:** batas minimal unit sebelum muncul peringatan stok menipis.
     - **HPP Satuan Beli (Rp):** harga beli modal per unit kemasan.
4. Pastikan sakelar **Tersedia untuk dijual di Kasir** aktif jika menu ingin langsung muncul di layar POS.
5. Klik **Simpan Produk**.

#### D. Mengatur Formula Resep & Menghitung HPP (`/recipes`) *(Wajib untuk Menu Racikan)*
Setelah produk tipe **Racikan Resep** disimpan, atur komposisi bahannya agar transaksi POS memotong stok bahan dengan benar:
1. Buka menu **Resep & HPP** (`/recipes`). Varian baru yang belum memiliki bahan akan ditandai chip **Belum ada resep**.
2. Klik tombol **Resep** pada baris menu & varian yang ingin diatur (`/recipes/edit/{id}`).
3. Klik **Tambah Bahan** untuk menambah baris komponen bahan baku.
4. Pada setiap baris komponen:
   - Pilih bahan baku pada kolom **Pilih Bahan Baku** (satuan otomatis menyesuaikan `gram`, `ml`, atau `pcs`).
   - Isi **Takaran per Porsi** sesuai pemakaian untuk 1 cup/porsi (mendukung angka desimal hingga `0.001`).
   - Kolom **Estimasi Biaya** menghitung otomatis biaya bahan per baris, sementara panel ringkasan bawah langsung memperbarui **Total Estimasi HPP per Cup** dan **Margin Laba Kotor (%)**.
5. Klik **Simpan Resep**. Sistem mencegah duplikasi bahan baku yang sama dalam satu resep varian.

#### E. Mengedit Menu, Mengubah Ketersediaan & Mengaktifkan Kembali (`/products`)
- **Ubah ketersediaan harian (Tersedia / Habis):** Pada tabel `/products`, klik langsung tombol **Tersedia** atau **Habis** di kolom *Tersedia* jika bahan suatu menu sedang kosong di hari berjalan tanpa menghapus menunya.
- **Edit data, varian, atau status aktif:** Klik ikon pensil (**Edit**) pada produk yang dipilih:
  - Anda dapat mengganti nama, kategori, deskripsi, harga dasar, foto, mengubah varian lama maupun menambah varian baru lewat **Tambah Varian** (tipe produk bersifat tetap dan tidak diubah setelah dibuat).
  - Matikan **Status Aktif Menu** untuk menyembunyikan menu permanen dari layar POS. Produk berstatus `Nonaktif` tetap tampil di daftar `/products` dengan penanda **Nonaktif** sehingga Owner dapat membukanya kembali lewat **Edit** dan menyalakan sakelar **Status Aktif Menu**.

### 4.3 Pemasok, Pembelian Bahan (PO) & Persediaan
1. **Pemasok (`/suppliers`):** Simpan daftar pemasok beserta kontak dan alamatnya.
2. **Pembelian Bahan (`/purchases`):**
   - Klik **Buat Pembelian Baru** (`/purchases/create`), pilih pemasok, tanggal, lalu tambahkan satu atau beberapa item bahan baku maupun produk kemasan beserta jumlah dan harga beli satuannya.
   - Anda dapat menyimpan sebagai **Draft** lebih dulu, atau mencentang opsi terima langsung saat pembuatan.
   - Untuk PO berstatus *Draft*, buka detail PO lalu klik **Terima Barang** ketika barang fisik tiba. Sistem akan menambah saldo stok, mencatat riwayat mutasi `purchase`, dan memperbarui **HPP rata-rata bergerak (moving average unit cost)**.
3. **Stok & Penyesuaian (`/inventory`):**
   - Tab **Saldo Stok Terkini** menampilkan stok fisik, HPP satuan, valuasi aset, dan status (`Aman` atau `Menipis`).
   - Tab **Riwayat Mutasi Stok** melacak seluruh keluar-masuk stok (`sale`, `purchase`, `adjustment`, `waste`, `void_return`, `initial`) dengan filter jenis dan tanggal.
   - Klik **Penyesuaian / Stok Opname** untuk menyamakan saldo sistem dengan hasil hitung fisik aktual (`adjustment`) atau mencatat barang rusak/basi (`waste`) dengan alasan wajib.

### 4.4 Laporan, Pembatalan (Void) & Ekspor CSV
1. **Laporan Penjualan (`/reports/sales`):**
   - Saring transaksi berdasarkan rentang tanggal, metode bayar (`Tunai` / `QRIS`), dan status (`Lunas` / `Dibatalkan`).
   - Klik nomor struk atau ikon printer untuk mencetak ulang struk.
   - **Void Transaksi (Khusus Owner):** Pada transaksi berstatus `Lunas`, klik tombol batal (ikon silang), masukkan alasan wajib, lalu konfirmasi. Saldo stok bahan/produk akan dikembalikan (`void_return`) dan saldo kas shift terkait disesuaikan otomatis.
   - Klik **Ekspor CSV** untuk mengunduh laporan transaksi.
2. **Laporan Stok (`/reports/inventory`):** Menampilkan rekap valuasi persediaan bahan dan produk kemasan beserta ekspor CSV.
3. **Laporan Laba Rugi (`/reports/finance`):** Menampilkan Penjualan Bersih, HPP Resep Terjual, Laba Kotor, rincian Beban Operasional per kategori, dan Estimasi Laba Bersih untuk rentang tanggal terpilih, lengkap dengan ekspor CSV.

### 4.5 Pengguna, Konfigurasi Toko & Audit Log
1. **Pengguna Kasir (`/users`):** Tambah akun baru (`owner` atau `kasir`, password minimal 6 karakter) serta aktifkan/nonaktifkan akun. Akun yang dinonaktifkan otomatis dikeluarkan dari sesi aktifnya.
2. **Konfigurasi Toko (`/settings`):** Atur nama gerai, slogan, alamat, nomor telepon, pesan footer struk, ukuran kertas thermal (`58 mm` atau `80 mm`), serta nama merchant dan NMID QRIS statis.
3. **Audit Log (`/audit-logs`):** Mencatat hingga 150 aktivitas terbaru sistem (login, logout, transaksi penjualan, void, buka/tutup shift, perubahan master data, penyesuaian stok, pengeluaran, dan perubahan pengaturan).

---

## 5. Pemeliharaan & Cadangan Database (CLI)

Untuk mencadangkan atau memulihkan database dari terminal (folder root proyek `street-coffee`):

- **Membuat backup SQL** (tersimpan di `storage/backups/backup_YYYYMMDD_HHMMSS.sql`):
  ```powershell
  php database/backup.php backup
  ```
- **Memulihkan database dari file backup:**
  ```powershell
  php database/backup.php restore storage/backups/nama_file_backup.sql
  ```

---

## 6. Pemecahan Masalah Umum

- **Tidak bisa masuk ke layar POS:** Pastikan Anda sudah membuka shift melalui **Shift Kas > Buka Shift**.
- **Transaksi ditolak karena stok tidak cukup:** Periksa saldo di **Stok & Penyesuaian** (`/inventory`). Catat penerimaan barang via **Pembelian Bahan** (`/purchases`) atau lakukan penyesuaian stok opname jika stok fisik sebenarnya tersedia.
- **Tampilan aplikasi masih versi lama di salah satu browser:** Lakukan muat ulang paksa (`Ctrl + F5`) agar Service Worker terbaru aktif.
- **Error koneksi database:** Pastikan service MySQL/MariaDB berjalan pada host/port yang sesuai di file `.env`.
