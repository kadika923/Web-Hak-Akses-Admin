# Merch Kampus: Toko Merchandise Kampus

Tugas UAS Pemrograman Web. Website toko merchandise kampus (kaos, hoodie, tote bag, tumbler, dan lainnya) dengan
manajemen hak akses (tamu, user, admin, dan Admin Kampus), dibuat dengan **CodeIgniter 4** dan **MySQL**.

🌐 **Website online:** _isi dengan alamat situs Anda, mis. https://merchkampus.infinityfreeapp.com_

## Menu yang dapat diakses
| No | Menu | Alamat | Akses |
|---|---|---|---|
| 1 | Beranda | `/` | Semua |
| 2 | Tentang Kami (About Us) | `/tentang` | Semua |
| 3 | Produk merchandise (isi pokok website) | `/produk` | Semua |
| 4 | Galeri | `/galeri` | Semua |
| 5 | Daftar / Masuk | `/register`, `/login` | Tamu |
| 6 | Dashboard | `/dashboard` | User dan admin |
| 7 | Profil, Produk Saya | `/profil`, `/saya/produk` | User dan admin |
| 8 | Panel admin: pengguna, produk, kategori, galeri, pengaturan | `/admin/...` | Admin |

## Pemenuhan ketentuan UAS
| Ketentuan | Pemenuhan |
|---|---|
| Minimal 5 menu | Beranda, Tentang Kami, Produk, Galeri, Daftar/Masuk, Dashboard |
| Pemisahan user (admin dan user) | Role `admin` dan `user`, dijaga filter `auth` dan `role:admin`; ditambah Admin Kampus yang paten |
| Database minimal 3 tabel | 5 tabel: `users`, `kategori`, `produk`, `galeri`, `pengaturan` |
| Framework (bukan website instan) | CodeIgniter 4, dibangun sendiri |
| CSS dan JS | CSS dan JavaScript ditulis sendiri (`public/assets`) |
| Online | Lihat [PANDUAN_ONLINE.md](PANDUAN_ONLINE.md) |

## Fitur
- **Tamu:** melihat beranda, tentang kami, katalog, detail produk, galeri; mendaftar akun.
- **User:** dashboard, profil (lihat, edit, ganti password, hapus akun), CRUD produk sendiri dengan upload gambar. Mencantumkan nomor HP di profil memunculkan tombol **Pesan via WhatsApp** pada produknya.
- **Admin:** CRUD pengguna (akun user), semua produk, kategori, dan foto galeri.
- **Admin Kampus:** admin utama yang paten. Hanya dia yang dapat mengubah **pengaturan website** (termasuk teks Tentang Kami), mengubah role, dan mengelola akun admin lain. Admin lain tidak dapat mengubah atau menghapusnya.
- Notifikasi untuk simpan, batal, hapus, dan error validasi.

## Menjalankan di komputer sendiri
Syarat: PHP 8.2+, Composer, MySQL (XAMPP). Buat database kosong `db_tugas4`, lalu:

```
composer install
copy env .env
php spark migrate
php spark db:seed DatabaseSeeder
php spark serve
```

Buka http://localhost:8080. Sesuaikan `.env` bila pengaturan database Anda berbeda.

## Akun demo (lokal)
| Akun | Email | Password |
|---|---|---|
| Admin Kampus | admin@kampus.test | admin123 |
| Admin | budi@kampus.test | budi12345 |
| Admin | dika@kampus.test | dika12345 |
| User | siti@kampus.test | siti12345 |

Pada website online, password akun demo sudah diganti dan diberikan terpisah kepada dosen.

## Hak akses
| Fitur | Tamu | User | Admin | Admin Kampus |
|---|:-:|:-:|:-:|:-:|
| Beranda, tentang, katalog, galeri | ✓ | ✓ | ✓ | ✓ |
| Register / login | ✓ | | | |
| Dashboard dan profil | | ✓ | ✓ | ✓ |
| CRUD produk sendiri | | ✓ | ✓ | ✓ |
| CRUD semua produk, kategori, galeri | | | ✓ | ✓ |
| CRUD akun user | | | ✓ | ✓ |
| Ubah role dan kelola akun admin | | | | ✓ |
| Pengaturan website | | | | ✓ |

## Perlindungan Admin Kampus
Akun dengan kolom `users.is_super = 1` dilindungi di beberapa lapis: tampilan (tombol disembunyikan),
controller (`Admin\Pengguna::tolak`), model (`UserModel` menolak penurunan role dan penghapusan),
dan `is_super` tidak ada di `$allowedFields` sehingga tidak bisa diisi dari form.

Detail lain: [PANDUAN.md](PANDUAN.md).
