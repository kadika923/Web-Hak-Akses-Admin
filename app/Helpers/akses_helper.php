<?php

/**
 * Helper hak akses & tampilan. Dimuat otomatis lewat BaseController ($helpers).
 *
 * Tiga tingkat akun:
 *   - Admin Kampus (role admin + is_super = 1) : paten, tidak bisa diubah/dihapus siapa pun
 *   - Admin biasa  (role admin)                : kelola user, produk, kategori, pengaturan
 *   - User         (role user)                 : kelola profil & produk miliknya sendiri
 */

if (! function_exists('id_login')) {
    function id_login(): int
    {
        return (int) session()->get('user_id');
    }
}

if (! function_exists('sudah_login')) {
    function sudah_login(): bool
    {
        return (bool) session()->get('logged_in');
    }
}

if (! function_exists('adalah_admin')) {
    function adalah_admin(): bool
    {
        return sudah_login() && session()->get('role') === 'admin';
    }
}

if (! function_exists('adalah_super')) {
    function adalah_super(): bool
    {
        return adalah_admin() && (bool) session()->get('is_super');
    }
}

if (! function_exists('boleh_ubah_user')) {
    /**
     * Boleh tidaknya admin yang sedang login mengedit/menghapus akun $target
     * dari panel admin.
     *  - Akun sendiri      : tidak (pakai halaman Profil)
     *  - Admin Kampus      : tidak, oleh siapa pun lewat panel admin
     *  - Admin biasa       : hanya Admin Kampus
     *  - User              : semua admin
     */
    function boleh_ubah_user(array $target): bool
    {
        if (! adalah_admin()) {
            return false;
        }
        if ((int) $target['id'] === id_login()) {
            return false;
        }
        if ((int) $target['is_super'] === 1) {
            return false;
        }
        if ($target['role'] === 'admin') {
            return adalah_super();
        }
        return true;
    }
}

if (! function_exists('boleh_ubah_role')) {
    /** Hanya Admin Kampus yang boleh menaikkan/menurunkan role akun lain. */
    function boleh_ubah_role(array $target): bool
    {
        return adalah_super()
            && (int) $target['is_super'] !== 1
            && (int) $target['id'] !== id_login();
    }
}

if (! function_exists('rupiah')) {
    function rupiah($angka): string
    {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('url_gambar')) {
    function url_gambar(?string $nama): ?string
    {
        return $nama ? base_url('uploads/produk/' . rawurlencode(basename($nama))) : null;
    }
}

if (! function_exists('inisial')) {
    function inisial(string $teks): string
    {
        $teks = trim($teks);
        return $teks === '' ? '?' : mb_strtoupper(mb_substr($teks, 0, 1));
    }
}

if (! function_exists('pengaturan')) {
    /** Baca pengaturan web dari tabel `pengaturan` (di-cache per request). */
    function pengaturan(string $kunci, string $default = ''): string
    {
        static $cache = null;
        if ($cache === null) {
            $cache = [];
            try {
                $baris = db_connect()->table('pengaturan')->get()->getResultArray();
                foreach ($baris as $b) {
                    $cache[$b['kunci']] = (string) $b['nilai'];
                }
            } catch (\Throwable $e) {
                // Tabel belum ada (migrasi belum dijalankan): pakai nilai default
            }
        }
        return $cache[$kunci] ?? $default;
    }
}

if (! function_exists('nomor_wa')) {
    /** Ubah nomor HP Indonesia (08xx / +628xx) menjadi format wa.me (628xx). Null bila tidak valid. */
    function nomor_wa(?string $hp): ?string
    {
        $angka = preg_replace('/\D+/', '', (string) $hp);
        if ($angka === '') {
            return null;
        }
        if (str_starts_with($angka, '0')) {
            $angka = '62' . substr($angka, 1);
        } elseif (str_starts_with($angka, '8')) {
            $angka = '62' . $angka;
        }
        return (strlen($angka) >= 10 && strlen($angka) <= 15) ? $angka : null;
    }
}

if (! function_exists('ekstensi_gambar_sah')) {
    /**
     * Periksa ISI file (bukan nama/ekstensinya). Mengembalikan 'jpg', 'png', atau 'webp'
     * bila file benar-benar gambar yang diizinkan, selain itu null.
     */
    function ekstensi_gambar_sah(string $path): ?string
    {
        $info = @getimagesize($path);
        if ($info === false) {
            return null;
        }
        return match ($info[2]) {
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG  => 'png',
            IMAGETYPE_WEBP => 'webp',
            default        => null,
        };
    }
}
