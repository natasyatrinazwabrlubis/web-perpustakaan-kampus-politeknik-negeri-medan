# Web Perpustakaan Digital - Politeknik Negeri Medan

Sistem perpustakaan digital lengkap dengan portal pengguna dan panel administrator. Dibangun dengan PHP & MySQL, siap untuk hosting.

## 🚀 Fitur Utama

- **Halaman Utama Public** - Menampilkan buku terbaru dan kategori populer
- **Portal User** - Login, dashboard, daftar buku, peminjaman, dan pengembalian
- **Panel Admin** - Manajemen buku, anggota, peminjaman, pengembalian, dan laporan
- **Sistem Konfigurasi Database** - Mudah diubah untuk hosting

## 📁 Struktur Folder

```
web-perpustakaan/
├── index.php              # Halaman utama public (root)
├── .htaccess              # Konfigurasi Apache untuk hosting
├── config/
│   ├── config.php         # Konfigurasi utama aplikasi
│   ├── db-config.php      # Kredensial database (EDIT INI untuk hosting)
│   ├── db-config.example.php  # Template konfigurasi database
│   └── README-DATABASE.md # Panduan konfigurasi database
├── user/                  # Portal pengguna
│   ├── login.html         # Halaman login
│   ├── dashboard.html     # Dashboard pengguna
│   ├── books.html         # Daftar buku
│   ├── book-detail.html   # Detail buku
│   ├── my-loans.html      # Peminjaman saya
│   ├── request-login.html # Permohonan nomor login
│   ├── css/
│   │   └── style.css      # Stylesheet user
│   └── *.php              # API endpoints untuk user
├── admin/                 # Panel administrator
│   ├── login.html         # Login admin
│   ├── dashboard.html     # Dashboard admin
│   ├── books.html         # Manajemen buku
│   ├── add-book.html      # Form tambah buku
│   ├── members.html       # Manajemen anggota
│   ├── loans.html         # Persetujuan peminjaman
│   ├── returns.html       # Pengelolaan pengembalian
│   ├── reports.html       # Laporan
│   ├── login-requests.html # Permohonan login
│   ├── css/
│   │   └── admin.css      # Stylesheet admin
│   └── *.php              # API endpoints untuk admin
├── uploads/               # Folder upload cover buku
└── database/
    └── perpustakaan.sql   # File SQL untuk import database
```

## 🛠️ Instalasi & Konfigurasi

### 1. Upload File ke Hosting

Upload semua file ke folder `public_html` atau `www` di hosting Anda.

### 2. Konfigurasi Database

1. Buka file `config/db-config.php`
2. Edit kredensial database sesuai hosting Anda:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'username_database_hosting');
define('DB_PASS', 'password_database_hosting');
define('DB_NAME', 'nama_database_hosting');
```

### 3. Import Database

1. Buat database baru di hosting
2. Import file `database/perpustakaan.sql` ke database tersebut
3. Pastikan nama database sesuai dengan yang ada di `db-config.php`

### 4. Set Permission

Pastikan folder `uploads/` memiliki permission yang memungkinkan upload file (biasanya 755 atau 777).

## 📄 Struktur Halaman

### Public
- `index.php` – Halaman utama: hero, buku terbaru, kategori populer

### User Portal
- `user/login.html` – Form login pengguna
- `user/dashboard.html` – Dashboard: ringkasan pinjaman aktif, jatuh tempo, riwayat
- `user/books.html` – Daftar buku lengkap dengan filter kategori & status
- `user/book-detail.html` – Detail buku (cover, metadata, stok, tombol pinjam)
- `user/my-loans.html` – Daftar peminjaman aktif & riwayat dengan tombol pengembalian
- `user/request-login.html` – Form permohonan nomor login

### Admin Panel
- `admin/login.html` – Login administrator
- `admin/dashboard.html` – Dashboard: KPI admin, total buku, anggota, peminjaman aktif
- `admin/books.html` – Tabel kelola buku + akses ke form tambah buku
- `admin/add-book.html` – Form tambah buku baru
- `admin/members.html` – Manajemen anggota (tambah, edit, hapus)
- `admin/loans.html` – Persetujuan peminjaman (setujui/tolak)
- `admin/returns.html` – Pengelolaan pengembalian termasuk perhitungan denda
- `admin/reports.html` – Ringkasan laporan bulanan, buku terpopuler, anggota aktif
- `admin/login-requests.html` – Manajemen permohonan nomor login

## 🗄️ Struktur Database

### Tabel `users`
| Field   | Tipe             | Keterangan                  |
| ------- | ---------------- | --------------------------- |
| id      | INT (PK, AI)     | ID unik                     |
| nama    | VARCHAR(100)     | Nama lengkap                |
| username| VARCHAR(60)      | Username login (unik)       |
| password| VARCHAR(255)     | Password terenkripsi        |
| role    | ENUM('admin','user') | Hak akses aplikasi   |

### Tabel `books`
| Field   | Tipe         | Keterangan                |
| ------- | ------------ | ------------------------- |
| id      | INT (PK, AI) | ID unik buku              |
| judul   | VARCHAR(150) | Judul buku                |
| penulis | VARCHAR(120) | Nama penulis              |
| kategori| VARCHAR(80)  | Kategori utama            |
| tahun   | INT          | Tahun terbit              |
| stok    | INT          | Jumlah eksemplar tersedia |
| cover   | VARCHAR(255) | Path/URL cover buku       |

### Tabel `loan_requests`
Tabel untuk menyimpan data peminjaman buku.

### Tabel `login_requests`
Tabel untuk menyimpan permohonan nomor login dari pengguna baru.

> Lihat file `database/perpustakaan.sql` untuk struktur lengkap database.

## 🔧 Konfigurasi Hosting

File `.htaccess` sudah dikonfigurasi untuk:
- Set `index.php` sebagai halaman default
- Security headers (X-Frame-Options, XSS Protection, dll)
- Proteksi file sensitif (config.php, db-config.php)
- GZIP compression
- Browser caching
- Disable directory browsing

## 📝 Catatan Penting

1. **Keamanan**: Jangan commit file `config/db-config.php` ke Git jika berisi kredensial production
2. **Upload**: Pastikan folder `uploads/` memiliki permission yang sesuai
3. **Database**: Import file `database/perpustakaan.sql` sebelum menggunakan aplikasi
4. **PHP Version**: Pastikan hosting mendukung PHP 7.4 atau lebih tinggi

## 🎨 Teknologi yang Digunakan

- **Frontend**: HTML5, CSS3, Bootstrap 5.3, JavaScript
- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Server**: Apache (dengan mod_rewrite)

## 📞 Support

Untuk pertanyaan atau bantuan, silakan hubungi administrator sistem.

---

© 2025 Perpustakaan Politeknik Negeri Medan · Mudah, cepat, modern