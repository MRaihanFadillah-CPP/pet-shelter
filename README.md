# PawHaven Shelter - Website Informasi Adopsi Hewan Peliharaan

Proyek tugas akhir mata kuliah **Pemrograman Web Dasar** berupa website informasi dan pengelolaan data adopsi hewan peliharaan. Pengunjung dapat mencari hewan, memfilter berdasarkan jenis dan status adopsi, lalu melihat profil lengkap hewan. Administrator dapat mengelola data hewan melalui dashboard yang dilindungi login.

## Fitur Utama

### Halaman publik
- Navbar responsif dengan logo shelter dan tombol Login Admin.
- Hero section yang menjelaskan tujuan adopsi hewan.
- Pencarian hewan berdasarkan nama.
- Filter berdasarkan jenis (`Kucing`, `Anjing`, `Lainnya`) dan status adopsi (`Tersedia`, `Sudah Diadopsi`).
- Grid kartu hewan dengan foto, nama, jenis, umur, badge vaksin, dan badge status adopsi.
- Halaman detail profil hewan.
- Rekomendasi hewan lain dengan jenis yang sama.
- Tombol ajakan adopsi melalui WhatsApp.
- Tampilan responsif untuk desktop, tablet, dan mobile.

### Autentikasi dan keamanan
- Login admin menggunakan `password_verify()`.
- Validasi field kosong dan pesan error yang jelas.
- Session regeneration setelah login berhasil.
- Middleware `admin/auth_check.php` untuk melindungi seluruh halaman admin.
- Logout menghapus session dan cookie session.
- CSRF token pada form login dan form CRUD.
- Seluruh query database menggunakan PDO prepared statements.
- Output di-escape dengan `htmlspecialchars()` untuk mencegah XSS.

### Dashboard admin
- Ringkasan jumlah total hewan, hewan tersedia, sudah diadopsi, dan sudah vaksin.
- Tabel data hewan lengkap dengan foto, status, dan aksi.
- Tambah data hewan beserta upload foto.
- Edit data hewan, ganti foto secara opsional, dan ubah status adopsi.
- Hapus data hewan beserta file fotonya.
- Pesan flash untuk setiap aksi berhasil atau gagal.
- Perubahan langsung tercermin di halaman publik.

### Validasi upload foto
- Format yang diizinkan: `jpg`, `jpeg`, `png`, `webp`.
- Ukuran maksimal 2 MB.
- Validasi ekstensi, MIME type menggunakan `finfo`, dan `getimagesize`.
- Nama file diubah otomatis menjadi unik, contoh: `pet-20261121-103000-a1b2c3d4e5f6.jpg`.
- Foto disimpan di folder `/uploads`.
- Folder uploads dilindungi `.htaccess` dari eksekusi skrip dan directory listing.
- Ilustrasi SVG bawaan dilindungi dari penghapusan karena juga dipakai sebagai dekorasi halaman publik dan fallback. Foto hasil upload tetap dihapus saat data hewan dihapus.

## Teknologi

- **Backend:** PHP Native dengan PDO.
- **Database:** MySQL / MariaDB.
- **Frontend:** HTML5, Tailwind CSS via CDN, Vanilla JavaScript.
- **Font:** Plus Jakarta Sans via Google Fonts.
- **Ikon:** SVG inline.
- **Gambar contoh:** ilustrasi SVG lokal di folder `/uploads`.

Tidak ada proses build. Tailwind CSS dimuat langsung dari CDN sehingga proyek dapat dijalankan di localhost tanpa `npm install`.

## Kebutuhan Sistem

- XAMPP, Laragon, atau web server lokal lain.
- PHP 7.4 atau lebih baru. Disarankan PHP 8.1+.
- MySQL atau MariaDB.
- Ekstensi PHP: `pdo_mysql`, `fileinfo`, `mbstring` (disarankan).
- Koneksi internet saat membuka halaman untuk memuat Tailwind CSS, Google Fonts, dan CDN lainnya.

## Instalasi

1. **Salin folder proyek**
   - XAMPP: letakkan folder `pet-shelter` di dalam `C:\xampp\htdocs\`.
   - Laragon: letakkan folder `pet-shelter` di dalam `C:\laragon\www\`.

2. **Jalankan Apache dan MySQL** melalui control panel XAMPP/Laragon.

3. **Impor database**

   > Penting: XAMPP dan Laragon memakai server MySQL yang berbeda (data terpisah). Impor database ke MySQL yang benar-benar dipakai.

   **Jika memakai XAMPP:**
   - Buka `http://localhost/phpmyadmin`.
   - Pilih tab **Import**, lalu pilih file `database.sql`.
   - Klik **Go / Kirim**.

   **Jika memakai Laragon:**
   - Buka Adminer bawaan Laragon: `http://localhost/adminer/` (System: MySQL, Server: `127.0.0.1`, Username: `root`, Password: kosong), lalu pilih database/import `database.sql`.
   - Atau lewat HeidiSQL: jalankan `C:\laragon\bin\heidisql\heidisql.exe`, host `127.0.0.1`, user `root`, tanpa password, lalu import `database.sql`.
   - Atau lewat terminal:
     ```powershell
     & "C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe" -u root -e "source database.sql"
     ```

   **Alternatif umum melalui terminal:**
   ```bash
   mysql -u root -p < database.sql
   ```

   File SQL akan membuat database `db_pet_shelter`, tiga tabel (`admins`, `hewan_adopsi`, `sessions`), satu akun admin, dan enam data hewan contoh. File SQL juga melakukan `DROP TABLE` terlebih dahulu, jadi impor ulang akan mereset data hewan dan admin.

   Cara mengecek database sudah masuk:
   ```powershell
   & "C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe" -u root -e "USE db_pet_shelter; SHOW TABLES; SELECT COUNT(*) FROM hewan_adopsi;"
   ```

4. **Sesuaikan koneksi database**
   - Buka `config/koneksi.php`.
   - Sesuaikan konstanta berikut jika diperlukan:
     ```php
     define('DB_HOST', '127.0.0.1');
     define('DB_PORT', '3306');
     define('DB_NAME', 'db_pet_shelter');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     ```
   - Default XAMPP/Laragon biasanya menggunakan user `root` tanpa password.

5. **Pastikan folder uploads dapat ditulis**
   - Di Windows biasanya sudah otomatis.
   - Di Linux/macOS:
     ```bash
     chmod -R 775 uploads
     ```

6. **Buka aplikasi**
   - Halaman publik: `http://localhost/pet-shelter/`
   - Login admin: `http://localhost/pet-shelter/auth/login.php`

7. **Menjalankan dengan PHP built-in server (opsional)**
   ```bash
   php -S localhost:8000 -t pet-shelter
   ```
   Lalu buka `http://localhost:8000/`.

## Akun Demo

| Keterangan | Nilai |
| --- | --- |
| URL login | `/auth/login.php` |
| Username | `admin` |
| Password | `admin123` |

Untuk mengganti password, buat hash baru dengan perintah:

```bash
php -r "echo password_hash('passwordbaru', PASSWORD_DEFAULT);"
```

Lalu perbarui kolom `password_hash` pada tabel `admins` melalui Adminer (`http://localhost/adminer/` untuk Laragon) atau phpMyAdmin (XAMPP), atau impor ulang data awal.

## Deploy ke Vercel

Proyek ini sudah dilengkapi konfigurasi untuk berjalan di Vercel (serverless) dengan runtime komunitas `vercel-php@0.7.4` (PHP 8.3). Karena Vercel tidak menyediakan MySQL lokal dan filesystem-nya read-only, aplikasi otomatis beralih ke mode produksi serverless:

- Database MySQL eksternal melalui environment variable `DB_*`.
- Session disimpan di tabel `sessions` (driver `db`).
- Foto yang diunggah admin disimpan sebagai data URI di kolom `foto` (driver `db`).
- Permintaan PHP diarahkan oleh `vercel.json` ke wrapper di folder `api/`; aset gambar statis dilayani dari folder `public/uploads/`.

### 1. Siapkan database MySQL cloud

Gunakan MySQL eksternal yang dapat diakses dari internet, misalnya **TiDB Cloud Serverless** (free tier) atau **Aiven MySQL** (free tier).

1. Buat cluster dan database `db_pet_shelter`.
2. Impor file `database.sql` melalui SQL editor atau client MySQL (DBeaver / TablePlus / `mysql` CLI).
3. Catat `host`, `port`, `database`, `username`, dan `password`.
4. Pastikan koneksi TLS/SSL diizinkan bila penyedia mewajibkannya.

### 2. Push ke GitHub

Repo: `https://github.com/MRaihanFadillah-CPP/pet-shelter` (branch `main`).

### 3. Import di Vercel

1. Buka dashboard Vercel → **Add New** → **Project** → import repositori GitHub `pet-shelter`.
2. Framework Preset: **Other** (biarkan Build Command dan Install Command kosong; konfigurasi ada di `vercel.json`).
3. Tambahkan Environment Variables berikut (untuk Production, Preview, dan Development):

| Variable | Wajib | Contoh | Keterangan |
| --- | --- | --- | --- |
| `DB_HOST` | Ya | `gateway01.ap-southeast-1.prod.aws.tidbcloud.com` | Host database cloud |
| `DB_PORT` | Ya | `4000` (TiDB) / `25060` (Aiven) / `3306` | Port database |
| `DB_NAME` | Ya | `db_pet_shelter` | Nama database |
| `DB_USER` | Ya | `xxxxxxxx.root` | Username database |
| `DB_PASS` | Ya | `rahasia` | Password database |
| `DB_SSL` | Disarankan | `true` | Aktifkan koneksi TLS |
| `DB_SSL_VERIFY` | Tidak | `false` | Verifikasi sertifikat server |
| `DB_SSL_CA` | Tidak | `/path/ke/ca.pem` | Path sertifikat CA (opsional) |
| `APP_DEBUG` | Tidak | `false` | Default otomatis `false` di Vercel |
| `SESSION_DRIVER` | Otomatis | `db` | Terisi otomatis di Vercel |
| `UPLOAD_STORAGE` | Otomatis | `db` | Terisi otomatis di Vercel |

4. Klik **Deploy**.

### 4. Tes setelah deploy

- Halaman publik: `https://<project>.vercel.app/`
- Login admin: `https://<project>.vercel.app/auth/login.php` (`admin` / `admin123`)
- Dashboard: `https://<project>.vercel.app/admin/index.php`
- Pastikan tambah/edit/hapus data, upload foto, dan login/logout berjalan.

### Catatan Vercel

- `vercel-php` adalah runtime komunitas (bukan runtime resmi Vercel) dan repo aslinya sudah diarsipkan. Untuk tugas/demo, runtime ini masih dapat digunakan.
- Batas ukuran upload foto tetap 2 MB (setelah base64 sekitar 2,7 MB, masih di bawah batas body Vercel).
- Untuk pengembangan lokal (XAMPP/Laragon), tidak ada perubahan perilaku: session memakai file dan foto disimpan di folder `uploads/`.
- Jika ingin hosting PHP klasik tanpa serverless, cukup gunakan file proyek ini di hosting PHP + MySQL seperti biasa (tanpa `api/` dan `vercel.json`).

## Struktur Proyek

```text
pet-shelter/
├── api/                          # Wrapper serverless untuk Vercel
├── public/uploads/               # Aset gambar statis untuk Vercel
├── vercel.json                   # Konfigurasi routing & runtime Vercel
├── admin/
│   ├── auth_check.php       # Middleware pengecekan session admin
│   ├── edit.php             # Form dan proses edit data hewan
│   ├── hapus.php            # Proses hapus data dan file foto
│   ├── index.php            # Dashboard admin
│   ├── tambah.php           # Form dan proses tambah data hewan
│   └── partials/
│       ├── header.php       # Layout atas dashboard admin
│       └── footer.php       # Layout bawah + JavaScript admin
├── auth/
│   ├── login.php            # Halaman login admin
│   └── logout.php           # Destroy session dan redirect
├── config/
│   ├── helpers.php          # Helper umum, validasi, upload, CSRF
│   ├── koneksi.php          # Koneksi PDO ke database (mendukung env)
│   └── session_handler.php  # Session handler database untuk Vercel
├── partials/
│   ├── flash.php            # Komponen pesan flash
│   ├── public_footer.php    # Footer halaman publik
│   └── public_header.php    # Navbar dan head halaman publik
├── uploads/
│   ├── .gitkeep
│   ├── .htaccess            # Proteksi folder upload
│   ├── placeholder.svg      # Fallback foto
│   ├── kucing-oreo.svg
│   ├── kucing-mochi.svg
│   ├── kucing-luna.svg
│   ├── anjing-bruno.svg
│   ├── anjing-coco.svg
│   └── anjing-rocky.svg
├── database.sql             # Struktur database + data awal
├── detail.php               # Halaman detail hewan
├── index.php                # Halaman publik utama
└── README.md
```

## Skema Database

Database: `db_pet_shelter`

### Tabel `admins`

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| id | INT AUTO_INCREMENT | Primary key |
| username | VARCHAR(50) | Unik, wajib |
| password_hash | VARCHAR(255) | Hash password |

### Tabel `hewan_adopsi`

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| id | INT AUTO_INCREMENT | Primary key |
| nama_hewan | VARCHAR(100) | Wajib |
| jenis | ENUM('Kucing','Anjing','Lainnya') | Wajib |
| umur | VARCHAR(50) | Contoh: "4 Bulan" |
| status_vaksin | ENUM('Sudah Vaksin','Belum Vaksin') | Wajib |
| status_adopsi | ENUM('Tersedia','Sudah Diadopsi') | Default "Tersedia" |
| deskripsi | TEXT | Wajib |
| foto | MEDIUMTEXT | Nama file di folder uploads atau data URI (mode Vercel) |
| created_at | TIMESTAMP | Default waktu saat ini |

### Tabel `sessions`

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| id | VARCHAR(128) | Primary key (session ID) |
| data | MEDIUMBLOB | Data session terserialisasi |
| last_activity | INT UNSIGNED | Unix timestamp aktivitas terakhir |

## Alur Penggunaan Admin

1. Buka halaman login dan masukkan akun demo.
2. Dashboard menampilkan ringkasan data dan tabel hewan.
3. Klik **Tambah Hewan** untuk mengunggah data baru.
4. Klik **Edit** untuk mengubah data, mengganti foto, atau mengubah status adopsi.
5. Klik **Hapus** untuk menghapus data beserta fotonya.
6. Semua perubahan langsung terlihat di halaman publik tanpa langkah tambahan.
7. Klik **Logout** untuk mengakhiri session admin.

## Checklist Pengujian

- [ ] Database berhasil diimpor dan menampilkan enam data awal.
- [ ] Halaman publik menampilkan kartu hewan dengan badge yang sesuai.
- [ ] Pencarian nama "Oreo" menampilkan satu hasil.
- [ ] Filter jenis "Anjing" dan status "Sudah Diadopsi" berfungsi.
- [ ] Halaman detail menampilkan profil lengkap dan rekomendasi hewan lain.
- [ ] Akses langsung `/admin/index.php` tanpa login diarahkan ke halaman login.
- [ ] Login dengan password salah menampilkan pesan error.
- [ ] Login dengan `admin` / `admin123` berhasil.
- [ ] Tambah data tanpa foto menampilkan error validasi.
- [ ] Upload file selain JPG/JPEG/PNG/WEBP ditolak.
- [ ] Upload file lebih dari 2 MB ditolak.
- [ ] Data baru muncul di halaman publik setelah disimpan.
- [ ] Perubahan status adopsi langsung terlihat di halaman publik.
- [ ] Hapus data juga menghapus file foto dari folder uploads.
- [ ] Logout mengakhiri session dan dashboard tidak dapat diakses kembali.

## Troubleshooting

### Koneksi database gagal
Pastikan MySQL/MariaDB berjalan, database `db_pet_shelter` sudah diimpor, dan konfigurasi pada `config/koneksi.php` sesuai.

### Unknown database `db_pet_shelter`
Impor ulang `database.sql` melalui Adminer/phpMyAdmin. Pastikan database tersebut diimpor ke server MySQL yang sedang berjalan (XAMPP dan Laragon punya data MySQL terpisah) dan pengguna MySQL memiliki izin membuat database.

### Upload foto gagal
- Periksa `upload_max_filesize` dan `post_max_size` pada `php.ini` (minimal 2M).
- Pastikan folder `uploads` ada dan dapat ditulis.
- Pastikan file benar-benar gambar JPG, PNG, atau WEBP yang valid.

### Tampilan tidak sesuai atau Tailwind tidak aktif
Tailwind CSS dimuat dari CDN sehingga membutuhkan koneksi internet. Jika ingin sepenuhnya offline, gunakan Tailwind CLI untuk membuat file CSS lokal.

### Halaman admin terus kembali ke login
- Pastikan cookie browser diaktifkan.
- Pastikan session PHP dapat ditulis pada folder temporary server.
- Coba hapus cookie untuk `localhost`, lalu login kembali.

### Login gagal padahal password benar
Pastikan kolom `password_hash` berisi hash yang valid. Cara termudah adalah impor ulang `database.sql` atau buat hash baru menggunakan `password_hash()`.

### `.htaccess` menimbulkan error pada server Nginx
File `.htaccess` hanya berlaku pada Apache. Pada Nginx, atur aturan proteksi folder upload melalui konfigurasi server.

## Catatan untuk Produksi

- Ubah `APP_DEBUG` menjadi `false` pada `config/helpers.php`.
- Ganti password admin dan kredensial database.
- Gunakan HTTPS.
- Batasi akses folder uploads hanya untuk file gambar.
- Jangan menampilkan detail error database kepada pengguna.
- Ganti nomor WhatsApp, email, dan alamat pada konstanta di `config/helpers.php` agar sesuai dengan data shelter sebenarnya.

## Pembagian Kontribusi Anggota Kelompok

Silakan ganti placeholder di bawah ini dengan data anggota kelompok yang sebenarnya.

| No | Nama Anggota | NIM | Peran / Pembagian Tugas | Persentase |
| --- | --- | --- | --- | --- |
| 1 | Nama Anggota 1 | NIM-1 | Perancangan database, koneksi PDO, autentikasi dan session | 25% |
| 2 | Nama Anggota 2 | NIM-2 | Halaman publik, desain UI Tailwind, halaman detail | 25% |
| 3 | Nama Anggota 3 | NIM-3 | Dashboard admin, CRUD, validasi upload foto | 25% |
| 4 | Nama Anggota 4 | NIM-4 | Data dummy, pengujian, dokumentasi dan laporan | 25% |

## Kredit

- Tailwind CSS via CDN.
- Google Fonts - Plus Jakarta Sans.
- Ikon dan ilustrasi SVG dibuat khusus untuk proyek ini.
- Beberapa pola ikon terinspirasi dari Heroicons (MIT License).

Proyek ini dibuat untuk keperluan pembelajaran dan tugas akhir mata kuliah Pemrograman Web Dasar.
