<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class GaleriSeeder extends Seeder
{
    public function run()
    {
        if ($this->db->table('galeri')->countAllResults() > 0) {
            return;
        }
        $now = date('Y-m-d H:i:s');
        // Gambar contoh (ilustrasi). Ganti dengan foto asli lewat Admin > Galeri Foto.
        $data = [
            ['Peluncuran Koleksi',   'Peluncuran koleksi merchandise terbaru',      'galeri-peluncuran.jpg'],
            ['Proses Sablon Kaos',   'Proses sablon kaos angkatan di studio kampus', 'galeri-sablon.jpg'],
            ['Sesi Foto Produk',     'Pemotretan produk untuk katalog online',       'galeri-foto.jpg'],
            ['Bazar Merchandise',    'Bazar merchandise di halaman kampus',          'galeri-bazar.jpg'],
            ['Pengemasan Pesanan',   'Tim sedang mengemas pesanan pelanggan',        'galeri-kemas.jpg'],
            ['Tim Kreatif Kampus',   'Mahasiswa kreator di balik desain merchandise', 'galeri-tim.jpg'],
        ];
        foreach ($data as [$judul, $ket, $gambar]) {
            $this->db->table('galeri')->insert([
                'judul' => $judul, 'keterangan' => $ket, 'gambar' => $gambar,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }
}
