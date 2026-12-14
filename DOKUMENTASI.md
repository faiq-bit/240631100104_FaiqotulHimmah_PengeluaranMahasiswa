# Dokumentasi Singkat — Catatan Pengeluaran Mahasiswa

**Faiqotul Himmah · 240631100104 · Pemrograman CMS 5C**

## 1. Deskripsi Masalah
Banyak mahasiswa, terutama yang tinggal di kos, sering merasa uang bulanan cepat habis tetapi tidak tahu habis untuk apa saja. Pengeluaran kecil seperti makan, bensin, fotokopi, atau kuota internet jarang dicatat, sehingga sulit mengatur keuangan sampai akhir bulan.

## 2. Tujuan Aplikasi
- Membantu mahasiswa mencatat setiap pengeluaran dengan mudah.
- Menampilkan total pengeluaran dan rekap per kategori agar terlihat pos mana yang paling besar.
- Menjadi bahan evaluasi untuk mengatur keuangan bulan berikutnya.

## 3. Fitur
| Fitur | Keterangan |
|---|---|
| Login & logout | Hanya pemilik yang bisa membuka data; password di-hash |
| Halaman utama | Total, pengeluaran bulan ini, jumlah transaksi, rekap per kategori, transaksi terakhir |
| Daftar data | Tabel pengeluaran dari MySQL + total |
| Tambah data | Form tanggal, kategori (dropdown), keterangan, nominal |
| Edit data | Form terisi data lama, bisa diubah lalu disimpan |
| Hapus data | Ada konfirmasi "Yakin ingin menghapus data ini?" |
| Validasi | Kolom wajib tidak boleh kosong; nominal harus angka > 0 |
| Pesan sukses | Muncul setelah tambah, ubah, hapus |
| Pencarian & filter | Cari keterangan/kategori, filter per bulan |
| Responsif | Bootstrap 5, nyaman di laptop dan HP |

## 4. Struktur Tabel
Database: `db_pengeluaran` · Tabel: `pengeluaran`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id_pengeluaran` | INT(11), AUTO_INCREMENT | **Primary key** |
| `tanggal` | DATE | Tanggal pengeluaran |
| `kategori` | VARCHAR(50) | Makan / Kos / Transportasi / Internet & Pulsa / Kuliah / Pengembangan Diri / Kebutuhan Pribadi / Hiburan / Lainnya |
| `keterangan` | VARCHAR(255) | Penjelasan singkat |
| `nominal` | INT(11) | Jumlah uang (Rupiah) |
| `created_at` | TIMESTAMP | Waktu data dibuat (otomatis) |

Tabel: `admin` (untuk login)

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT, AUTO_INCREMENT | **Primary key** |
| `username` | VARCHAR(50), UNIQUE | Nama pengguna |
| `password` | VARCHAR(255) | Hasil `password_hash()` |
| `nama` | VARCHAR(100) | Nama yang tampil di navbar |

## 5. Alur MVC
1. Pengguna membuka URL, misalnya `/pengeluaran`.
2. **Controller** `Pengeluaran.php` menerima permintaan.
3. Controller memanggil **Model** `Pengeluaran_model.php` untuk mengambil/menyimpan data di MySQL.
4. Data dikirim ke **View** (`views/pengeluaran/...`) dan ditampilkan dengan Bootstrap.

## 6. Tangkapan Layar
_(Tempel screenshot dari laptop sendiri)_

1. Halaman login (+ pesan saat password salah)
2. Halaman utama
3. Daftar data
4. Form tambah
5. Validasi saat form kosong
6. Pesan berhasil ditambahkan
7. Form edit + pesan berhasil diubah
8. Konfirmasi hapus + pesan berhasil dihapus
9. Tampilan di layar HP (Inspect → mode responsif)
