# Panduan Menjalankan & Hosting Gratis — Sistem Big Data Barang PT ABC

Aplikasi ini dibangun menggunakan **PHP 8 + MySQL/MariaDB** (dengan dukungan otomatis **SQLite lokal** saat MySQL lokal belum dijalankan) dan telah memenuhi seluruh 8 poin tugas **Sistem Big Data Barang PT ABC Berbasis Web**:

1. Kategori resmi barang: **Elektronik**, **Pecah Belah**, dan **ATK**.
2. **1.000 data dummy** siap pakai (`Elektronik`: 380, `Pecah Belah`: 290, `ATK`: 330).
3. REST API sederhana (`api/barang.php`, `api/rekap.php`, `api/index.php`).
4. Akses API JSON langsung melalui browser.
5. View Data berbasis web dengan **server-side paging 10 data per halaman**, **pencarian**, **informasi total barang**, serta **grafik rekap jumlah barang per kategori** (Bar Chart & Doughnut Chart).
6. **Form Tambah Data Barang PT ABC** (langsung tersimpan ke database dan memperbarui total & grafik).
7. Siap di-hosting di **hosting gratis tanpa kartu kredit**.
8. Daftar checklist uji coba lengkap setelah hosting online.

---

## A. Cara Menjalankan di Lokal (Komputer Anda)

### Opsi 1 — Paling Cepat (Langsung tanpa XAMPP MySQL)
Buka PowerShell / Terminal di folder `c:\PT ABC`, lalu jalankan:
```powershell
php -S localhost:8080
```
Buka di browser:
- Dashboard Web: `http://localhost:8080/`
- API Data Barang (JSON): `http://localhost:8080/api/barang.php`
- API Rekap Kategori: `http://localhost:8080/api/rekap.php`
- Setup & Status DB: `http://localhost:8080/setup.php`

### Opsi 2 — Menggunakan XAMPP (Apache + MySQL)
1. Salin folder `c:\PT ABC` ke `C:\xampp\htdocs\pt-abc`.
2. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, buat database baru bernama `pt_abc_bigdata`.
4. Pilih database `pt_abc_bigdata` → tab **Import** → pilih file `database/pt_abc_1000_data.sql` → klik **Import/Go**.
5. Buka `http://localhost/pt-abc/` di browser (badge di pojok kanan atas otomatis menampilkan **MYSQL**).

---

## B. Cara Hosting Gratis (Poin 7 — Tanpa Kartu Kredit)

Paket file siap upload sudah tersedia di **`dist/pt-abc-hosting.zip`**.

### Rekomendasi #1: Alwaysdata (Terbaik untuk Web + API JSON)
Alwaysdata gratis (1 GB), tanpa kartu kredit, mendukung PHP 8 + MariaDB/MySQL, dan **tidak memblokir endpoint API** (bebas anti-bot JS challenge).

1. Daftar gratis di **https://www.alwaysdata.com/en/register/** (pilih paket **Free**).
2. Setelah login ke panel admin Alwaysdata:
   - Buka menu **Databases → MySQL** → buat database baru (mis. `namaakun_ptabc`) dan catat:
     - **Host**: `mysql-<namaakun>.alwaysdata.net`
     - **Database Name**: `<namaakun>_ptabc`
     - **Username** & **Password** MySQL
   - Buka menu **Files** (atau via FTP/SFTP) → masuk ke folder `www/` → upload seluruh isi `dist/pt-abc-hosting.zip` lalu ekstrak ke `www/`.
3. Edit file `www/config/config.php`:
   ```php
   define('DB_DRIVER', 'mysql');
   define('DB_HOST', 'mysql-NAMA_AKUN.alwaysdata.net');
   define('DB_NAME', 'NAMA_AKUN_ptabc');
   define('DB_USER', 'USER_MYSQL_ANDA');
   define('DB_PASS', 'PASSWORD_MYSQL_ANDA');
   ```
4. Isi 1.000 data dummy ke MySQL (pilih salah satu cara termudah):
   - **Cara 1 (1 Klik)**: Buka `https://<namaakun>.alwaysdata.net/setup.php` di browser → klik tombol **"Buat Tabel & Isi 1.000 Data Dummy"**.
   - **Cara 2 (phpMyAdmin)**: Buka phpMyAdmin dari panel Alwaysdata → pilih database → tab **Import** → unggah `database/pt_abc_1000_data.sql`.
5. Selesai! Akses web Anda di `https://<namaakun>.alwaysdata.net/`.

---

### Rekomendasi #2: InfinityFree (Alternatif cPanel / VistaPanel Familiar)
InfinityFree gratis (5 GB), tanpa kartu kredit, cocok untuk aplikasi PHP + MySQL standar.

1. Daftar gratis di **https://www.infinityfree.com/** → klik **Create Account** → pilih subdomain gratis (mis. `ptabc-bigdata.rf.gd`).
2. Masuk ke **Control Panel (VistaPanel)**:
   - Buka **MySQL Databases** → buat database baru (mis. `epiz_xxxx_ptabc`).
   - Catat **MySQL Host Name** (mis. `sqlXXX.infinityfree.com`), **MySQL User Name**, **Password**, dan **Database Name**.
3. Buka **Online File Manager** (atau pakai FileZilla FTP) → masuk ke folder `htdocs/`:
   - Hapus file `index2.html` bawaan jika ada.
   - Upload seluruh isi file proyek dari `dist/pt-abc-hosting.zip` ke dalam `htdocs/`.
4. Edit file `htdocs/config/config.php`:
   ```php
   define('DB_DRIVER', 'mysql');
   define('DB_HOST', 'sqlXXX.infinityfree.com');
   define('DB_NAME', 'if0_xxxxxxxx_ptabc');
   define('DB_USER', 'if0_xxxxxxxx');
   define('DB_PASS', 'PASSWORD_VPANEL_ANDA');
   ```
5. Isi 1.000 data dummy ke MySQL:
   - **Cara 1 (1 Klik)**: Buka `https://domain-anda.rf.gd/setup.php` → klik **"Buat Tabel & Isi 1.000 Data Dummy"**.
   - **Cara 2 (phpMyAdmin)**: Dari VistaPanel buka **phpMyAdmin** → klik database Anda → tab **Import** → unggah `database/pt_abc_1000_data.sql`.
6. Buka `https://domain-anda.rf.gd/` di browser!

> **Catatan keamanan setelah selesai setup di hosting:** Setelah 1.000 data berhasil masuk dan terverifikasi, Anda dapat menghapus file `setup.php` di server hosting agar tidak ada orang lain yang me-reset data.

---

## C. Checklist Uji Coba Setelah Hosting Online (Poin 4 & 8)

Gunakan daftar ini untuk menguji dan mengambil screenshot bukti tugas:

1. **Akses Halaman Utama Web**:
   - Buka `https://<domain-anda>/`
   - Pastikan kartu **Total Data Barang** menampilkan **1.000**, dengan rincian **Elektronik (380)**, **Pecah Belah (290)**, dan **ATK (330)**.
   - Pastikan **Grafik Batang** dan **Grafik Donat** rekap per kategori tampil dengan benar.
2. **Akses API lewat Browser (Poin 4)**:
   - Buka `https://<domain-anda>/api/barang.php` → tampil respon JSON 10 data barang + metadata paging + ringkasan kategori.
   - Buka `https://<domain-anda>/api/barang.php?search=Laptop` → tampil hasil pencarian JSON.
   - Buka `https://<domain-anda>/api/rekap.php` → tampil rekap jumlah barang per kategori.
3. **Uji Paging per 10 Data (Poin 5 & 8)**:
   - Klik halaman `2`, `3`, atau lompat ke halaman `100` pada tabel View Data → pastikan selalu tampil 10 data per halaman (`1–10`, `11–20`, dst.).
4. **Uji Pencarian & Filter Kategori (Poin 5 & 8)**:
   - Ketik kata kunci seperti `Laptop`, `Keramik`, `Kertas`, atau `ELK-0001` di kotak pencarian → pastikan tabel langsung menyaring hasil dengan highlight kata kunci.
   - Klik tombol filter `Elektronik`, `Pecah Belah`, dan `ATK`.
5. **Uji Form Tambah Data Barang (Poin 6)**:
   - Isi **Form Tambah Data Barang PT ABC** lalu klik **Simpan Data Barang**.
   - Pastikan muncul notifikasi sukses, data baru langsung muncul di baris teratas halaman 1, **Total Data Barang** naik menjadi **1.001**, dan grafik per kategori ikut bertambah!
