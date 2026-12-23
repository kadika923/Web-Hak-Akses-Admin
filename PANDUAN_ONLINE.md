# Panduan Meng-online-kan Website (InfinityFree, gratis)

Dosen meminta website **bisa diakses online**. Panduan ini memakai InfinityFree karena gratis,
mendukung PHP 8.2+ dan MySQL (proyek ini butuh PHP 8.2 ke atas). Waktu pengerjaan sekitar 30–60 menit.

> Batas pengumpulan: **5 Januari 2027**. Kerjakan beberapa hari sebelumnya agar ada waktu
> bila akun hosting butuh waktu aktif atau ada kendala.

## File yang Anda butuhkan
- `tugas4_hosting.zip` : seluruh website siap upload (sudah berisi `.htaccess` dan `vendor`)
- `db_tugas4.sql` : database (struktur + data contoh)
- `env.hosting` : contoh isi file `.env` untuk server

## 1. Buat akun dan situs
1. Daftar di https://www.infinityfree.com lalu verifikasi email.
2. Buat akun hosting baru (**Create Account**), pilih subdomain gratis, mis. `merchkampus.infinityfreeapp.com`.
3. Tunggu status akun **Active** (beberapa menit).

## 2. Buat database
1. Buka **Control Panel** akun hosting → **MySQL Databases**.
2. Buat database baru dengan nama `tugas4`. Hosting akan menambahkan awalan, jadi hasilnya mirip `if0_12345678_tugas4`.
3. Catat 4 data ini (ada di halaman yang sama / detail akun):
   - **MySQL Host Name** (mis. `sql123.infinityfree.com`)
   - **Nama database** (mis. `if0_12345678_tugas4`)
   - **Username** (mis. `if0_12345678`)
   - **Password** (biasanya password akun hosting/vPanel)

## 3. Impor database
1. Di Control Panel buka **phpMyAdmin** → **Connect Now**.
2. Klik database `if0_..._tugas4` di sisi kiri.
3. Tab **Import** → **Choose file** → pilih `db_tugas4.sql` → **Import/Go**.
4. Pastikan muncul 6 tabel: `users`, `kategori`, `produk`, `pengaturan`, `galeri`, `migrations`.

## 4. Upload website
Semua isi harus berada **langsung di dalam folder `htdocs`** (bukan di subfolder).

**Cara A: zip lalu ekstrak (lebih cepat)**
1. Buka **Online File Manager** → masuk folder `htdocs` → hapus file bawaan (mis. `index2.html`).
2. Upload `tugas4_hosting.zip` ke `htdocs`, lalu klik kanan → **Extract**.
3. Pastikan di `htdocs` langsung terlihat: `app`, `public`, `vendor`, `writable`, `.htaccess`, dan seterusnya.

**Cara B: FTP dengan FileZilla (bila tidak ada tombol Extract)**
1. Ekstrak `tugas4_hosting.zip` di komputer.
2. Sambungkan FileZilla (host, username, password FTP ada di detail akun hosting).
3. Upload **isi** folder hasil ekstrak ke `htdocs`. Ada ±3.000 file sehingga bisa memakan 10–20 menit.

## 5. Buat file `.env`
1. Di `htdocs` buat file baru bernama **`.env`** (pakai titik di depan).
2. Isi dengan isi `env.hosting`, lalu ganti semua `GANTI_...` dengan data dari langkah 2 dan alamat situs Anda.
3. `app.baseURL` harus diakhiri `/` dan sesuai alamat situs (pakai `https://` bila SSL aktif).

## 6. Uji
Buka alamat situs. Cek minimal:
- Beranda, Tentang Kami, Produk, Galeri tampil, gambar muncul.
- Daftar akun baru, login, dan logout bekerja.
- Login admin: tambah produk atau foto galeri, notifikasi muncul.

## 7. WAJIB setelah online: ganti password demo
Akun demo (`admin@kampus.test` / `admin123` dan lainnya) tercantum di README yang publik.
Setelah online, **login lalu ganti password** lewat menu **Profil → Edit Profil**, lalu
berikan akun/password terbaru kepada dosen dalam laporan pengumpulan, bukan di README.

## Bila ada masalah
| Gejala | Penyebab dan solusi |
|---|---|
| Error 500 | Buka `public/.htaccess`, hapus dua baris `Options ...`, simpan, coba lagi. |
| 404 di semua halaman selain beranda | Pastikan `.htaccess` ada di `htdocs` dan `mod_rewrite` aktif (default aktif). |
| Tampil "Whoops! We seem to have hit a snag" | Buka `writable/logs/` dan baca file log terbaru untuk melihat penyebabnya. |
| Tidak bisa terhubung ke database | Cek ulang host, nama DB, username, password di `.env` (huruf besar/kecil berpengaruh). |
| CSS dan gambar tidak muncul | `app.baseURL` di `.env` salah atau tidak diakhiri `/`. |
| Gagal upload gambar | Pastikan folder `public/uploads/produk` dan `public/uploads/galeri` ada dan bisa ditulis (izin 755). |

## Alternatif bila InfinityFree bermasalah
Hosting berbayar murah (mis. paket shared hosting Indonesia) memakai langkah yang sama:
upload ke `public_html`, impor `db_tugas4.sql` lewat phpMyAdmin, dan isi `.env`.
Pilih paket dengan PHP 8.2 atau lebih baru.
