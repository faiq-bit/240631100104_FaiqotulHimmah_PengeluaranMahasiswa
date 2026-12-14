# Catatan Pengeluaran Mahasiswa

Proyek UAS Pemrograman CMS — Gasal 2026/2027
**Nama:** Faiqotul Himmah · **NIM:** 240631100104 · **Kelas:** 5C
**Dosen:** Krisna Raditya Pratama, M.Pd.

Aplikasi web sederhana untuk mencatat pengeluaran harian mahasiswa (tanggal, kategori, keterangan, nominal), dibuat dengan **CodeIgniter 3**, **PHP**, **MySQL**, dan **Bootstrap 5**.

## Fitur
- Login pemilik (password disimpan dengan `password_hash`), semua halaman terkunci sebelum login, dan logout
- Halaman utama (dashboard): total pengeluaran, pengeluaran bulan ini, jumlah transaksi, rekap per kategori, dan transaksi terakhir
- Daftar pengeluaran dari database MySQL, dengan total di bagian bawah tabel
- Tambah, edit, dan hapus data (CRUD), dengan konfirmasi sebelum menghapus
- Validasi: semua kolom wajib diisi, nominal Rp 1 – Rp 100.000.000, tanggal tidak boleh melebihi hari ini
- Pesan sukses setelah data ditambah, diubah, atau dihapus
- Pencarian (keterangan/kategori) dan filter rentang tanggal, dengan tombol cepat Hari ini / Minggu ini / Bulan ini
- Tampilan responsif (laptop & HP) dengan Bootstrap

## Kebutuhan
- XAMPP (Apache + MySQL/MariaDB, PHP 7.4 – 8.3)
- Browser

## Cara Instalasi
1. Copy folder proyek ini ke `C:\xampp\htdocs\`, lalu rename menjadi `pengeluaran` (nama lain juga boleh).
2. Buka XAMPP Control Panel → **Start** Apache dan MySQL.
3. Buka `http://localhost/phpmyadmin` → tab **Import** → pilih file `database/db_pengeluaran.sql` → **Import**.
   Database `db_pengeluaran` dengan tabel `pengeluaran` (beserta data contoh) dan tabel `admin` akan dibuat otomatis.
   *(Jika database sudah pernah diimport sebelum fitur login ada, cukup import `database/tambahan_login.sql`.)*
4. Buka `http://localhost/pengeluaran` di browser, lalu login:
   - **Username:** `faiqotul`
   - **Password:** `faiqotul123`

## Konfigurasi Database
File: `application/config/database.php`

```php
'hostname' => 'localhost',
'username' => 'root',
'password' => '',
'database' => 'db_pengeluaran',
'dbdriver' => 'mysqli',
```

Sesuaikan `username`/`password` jika MySQL di komputer Anda memakai password.

## Struktur Kode (MVC)
```
application/
├── controllers/
│   ├── Auth.php                 # login, proses, logout
│   ├── Home.php                 # halaman utama (dashboard)
│   └── Pengeluaran.php          # index, tambah, edit, simpan, hapus
├── models/
│   ├── Auth_model.php           # cari akun di tabel admin
│   └── Pengeluaran_model.php    # query ke tabel pengeluaran
└── views/
    ├── auth/login.php           # halaman login
    ├── templates/header.php     # navbar + pesan sukses + logout
    ├── templates/footer.php
    ├── home.php
    └── pengeluaran/
        ├── index.php            # tabel data + pencarian
        └── form.php             # form tambah & edit
assets/                          # Bootstrap 5 & Bootstrap Icons (offline)
database/db_pengeluaran.sql      # ekspor database lengkap
database/tambahan_login.sql      # tabel admin saja (untuk update)
```

## Sumber & Bantuan
- Framework [CodeIgniter 3](https://codeigniter.com/), [Bootstrap 5](https://getbootstrap.com/), [Bootstrap Icons](https://icons.getbootstrap.com/).
- Pola controller (`index`, `tambah`, `edit`, `simpan`, `hapus`) mengikuti materi perkuliahan *Katalog Buku Perpustakaan CI3*; fitur login mengikuti *Materi Lanjutan* Langkah 10–16.
- **Penggunaan AI:** dalam pengerjaan proyek ini saya menggunakan bantuan AI (Claude) untuk merancang struktur tabel, menyusun kode awal CRUD, fitur login, tampilan Bootstrap, dan README. Seluruh kode telah saya pelajari, jalankan, dan uji sendiri.

## Video Demonstrasi
Link: _(isi link video di sini jika diminta)_
