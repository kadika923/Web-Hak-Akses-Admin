# Katalog Produk Kampus

Tugas UAS Pemrograman Web. Aplikasi katalog produk dengan manajemen hak akses
(tamu, user, admin, dan Admin Kampus), dibuat dengan **CodeIgniter 4** dan **MySQL**.

## Fitur
- **Tamu:** melihat beranda, katalog, dan detail produk; mendaftar akun.
- **User:** dashboard, profil (lihat, edit, ganti password, hapus akun), dan CRUD produk milik sendiri (termasuk upload gambar).
- **Admin:** CRUD pengguna, semua produk, kategori, dan pengaturan website.
- **Admin Kampus:** admin utama yang paten. Admin lain tidak dapat mengubah role, mengedit, atau menghapusnya.
- Notifikasi untuk simpan, batal, hapus, dan error validasi.

## Cara menjalankan
Syarat: PHP 8.2+, Composer, MySQL (XAMPP).

1. Buat database kosong bernama `db_tugas4` di phpMyAdmin.
2. Jalankan perintah berikut di folder proyek:

```
composer install
copy env .env
php spark migrate
php spark db:seed DatabaseSeeder
php spark serve
```

3. Buka http://localhost:8080

Bila perlu, sesuaikan pengaturan database di file `.env`
(`database.default.database`, `username`, `password`).

## Akun demo
| Akun | Email | Password |
|---|---|---|
| Admin Kampus | admin@kampus.test | admin123 |
| Admin | budi@kampus.test | budi12345 |
| Admin | dika@kampus.test | dika12345 |
| User | siti@kampus.test | siti12345 |

## Hak akses
| Fitur | Tamu | User | Admin | Admin Kampus |
|---|:-:|:-:|:-:|:-:|
| Lihat beranda dan katalog | ✓ | ✓ | ✓ | ✓ |
| Register / login | ✓ | | | |
| Dashboard dan profil | | ✓ | ✓ | ✓ |
| CRUD produk sendiri | | ✓ | ✓ | ✓ |
| CRUD semua produk dan kategori | | | ✓ | ✓ |
| CRUD akun user | | | ✓ | ✓ |
| Ubah role dan kelola akun admin | | | | ✓ |
| Pengaturan website | | | ✓ | ✓ |

## Perlindungan Admin Kampus
Akun dengan kolom `users.is_super = 1` dilindungi di beberapa lapis:
tampilan (tombol disembunyikan), controller (`Admin\Pengguna::tolak`),
model (`UserModel` menolak penurunan role dan penghapusan), dan
`is_super` tidak ada di `$allowedFields` sehingga tidak bisa diisi dari form.

Detail lengkap ada di [PANDUAN.md](PANDUAN.md).