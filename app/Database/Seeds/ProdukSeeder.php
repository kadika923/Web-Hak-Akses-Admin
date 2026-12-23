<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run()
    {
        if ($this->db->table('produk')->countAllResults() > 0) {
            return; // jangan dobel
        }

        $kat  = array_column($this->db->table('kategori')->get()->getResultArray(), 'id', 'nama');
        $user = array_column($this->db->table('users')->get()->getResultArray(), 'id', 'email');
        $now  = date('Y-m-d H:i:s');

        // [penjual, kategori, nama, deskripsi, harga, stok, gambar, status]
        $data = [
            ['admin@kampus.test', 'Pakaian',         'Kaos Angkatan 2026',  'Kaos katun combed 30s dengan sablon plastisol awet. Tersedia ukuran S sampai XXL.', 85000, 50, 'merch-kaos.jpg', 'tampil'],
            ['admin@kampus.test', 'Pakaian',         'Hoodie Kampus',       'Hoodie fleece tebal dengan bordir logo kampus di dada. Hangat dan nyaman dipakai seharian.', 175000, 30, 'merch-hoodie.jpg', 'tampil'],
            ['siti@kampus.test',  'Tas',             'Tote Bag Kanvas',     'Tote bag kanvas sablon manual, muat laptop 14 inci dan buku kuliah.', 45000, 40, 'merch-totebag.jpg', 'tampil'],
            ['siti@kampus.test',  'Aksesori',        'Gantungan Kunci Akrilik', 'Gantungan kunci akrilik dua sisi dengan desain logo dan maskot kampus.', 15000, 120, 'merch-gantungan.jpg', 'tampil'],
            ['budi@kampus.test',  'Aksesori',        'Topi Baseball',       'Topi baseball dengan bordir logo, tali belakang bisa diatur.', 55000, 35, 'merch-topi.jpg', 'tampil'],
            ['budi@kampus.test',  'Alat Tulis',      'Notebook Hardcover',  'Notebook hardcover 100 lembar dengan tali elastis dan logo kampus di sampul.', 35000, 60, 'merch-notebook.jpg', 'tampil'],
            ['dika@kampus.test',  'Peralatan Minum', 'Tumbler Stainless 450 ml', 'Tumbler stainless double wall, menjaga minuman tetap panas atau dingin hingga 6 jam.', 95000, 25, 'merch-tumbler.jpg', 'tampil'],
            ['dika@kampus.test',  'Aksesori',        'Pin Enamel Set',      'Satu set isi 3 pin enamel edisi terbatas. Masih tahap persiapan.', 25000, 80, 'merch-pin.jpg', 'draft'],
        ];

        foreach ($data as [$email, $namaKat, $nama, $desk, $harga, $stok, $gambar, $status]) {
            $this->db->table('produk')->insert([
                'user_id'     => $user[$email] ?? null,
                'kategori_id' => $kat[$namaKat] ?? null,
                'nama'        => $nama,
                'deskripsi'   => $desk,
                'harga'       => $harga,
                'stok'        => $stok,
                'gambar'      => $gambar,
                'status'      => $status,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }
    }
}
