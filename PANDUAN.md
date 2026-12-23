# Merch Kampus: Toko Merchandise Kampus — Tugas UAS Pemrograman Web (CodeIgniter 4)

## Cara menjalankan (XAMPP)
1. Timpa folder `C:\xampp\htdocs\tugas4` dengan isi proyek ini. Start **Apache** dan **MySQL**.
2. Buat database `db_tugas4` lewat phpMyAdmin (jika belum ada).
3. Di folder proyek jalankan:
   ```
   php spark migrate
   php spark db:seed DatabaseSeeder
   php spark serve
   ```
   Buka http://localhost:8080
   (Database lama aman: `migrate` hanya menambah tabel/kolom baru. Seeder boleh dijalankan ulang.)

## Akun demo
| Akun | Email | Password | Keterangan |
|---|---|---|---|
| **Admin Kampus** | admin@kampus.test | admin123 | Admin utama, PATEN |
| Budi (admin) | budi@kampus.test | budi12345 | Admin biasa |
| Dika (admin) | dika@kampus.test | dika12345 | Admin biasa |
| Siti (user) | siti@kampus.test | siti12345 | User biasa |

## Hak akses
| Fitur | Tamu | User | Admin | Admin Kampus |
|---|:-:|:-:|:-:|:-:|
| Lihat beranda, katalog, detail produk | ✓ | ✓ | ✓ | ✓ |
| Register / Login | ✓ | – | – | – |
| Dashboard, Profil (lihat/edit/hapus akun) | – | ✓ | ✓ | ✓ (tanpa hapus akun) |
| CRUD produk milik sendiri | – | ✓ | ✓ | ✓ |
| CRUD semua produk, kategori | – | – | ✓ | ✓ |
| CRUD pengguna (akun *user*) | – | – | ✓ | ✓ |
| Edit/hapus akun admin lain, ubah role | – | – | – | ✓ |
| Pengaturan website | – | – | – | ✓ |

## Aturan "Admin Kampus" (paten)
Akun dengan kolom `users.is_super = 1`. Admin lain (Budi, Dika) **tidak bisa**
mengubah role, mengedit, atau menghapusnya. Dijaga di 4 lapis:
1. **Tampilan** – tombol Edit/Hapus diganti label "Dilindungi".
2. **Controller** (`Admin\Pengguna::tolak`) – URL diketik manual pun ditolak.
3. **Model** (`UserModel`) – melempar error bila ada kode yang mencoba menurunkan role / menghapus akun `is_super`.
4. **Mass-assignment** – `is_super` tidak ada di `$allowedFields`, jadi tak bisa diisi dari form.

Tambahan keamanan: `AuthFilter` membaca role dari database tiap request, sehingga admin
yang diturunkan/dihapus langsung kehilangan akses tanpa menunggu logout.

## Notifikasi
Semua aksi memunculkan notifikasi (toast): **simpan** (hijau), **batal** (kuning),
**hapus** (hijau + dialog konfirmasi), dan **galat validasi** (merah).
Tombol *Batal* pada form mengirim `aksi=batal` sehingga ada notifikasi "dibatalkan".

## Struktur penting
- `app/Config/Routes.php` – semua rute (publik / auth / admin)
- `app/Helpers/akses_helper.php` – aturan hak akses (`boleh_ubah_user`, `boleh_ubah_role`, dll)
- `app/Controllers/` – `ProdukSaya` (CRUD produk), `Profil`, `Admin\{Pengguna,Produk,Kategori,Pengaturan}`
- `app/Database/Migrations/` – 4 migrasi baru (kolom users, kategori, produk, pengaturan)
- `public/assets/` – CSS & JS; `public/uploads/produk/` – gambar produk
