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

        $data = [
            ['admin@kampus.test', 'Makanan & Minuman', 'Kopi Arabika 250 g', 'Biji kopi arabika sangrai medium dari petani binaan kampus.', 65000, 40, 'tampil'],
            ['admin@kampus.test', 'Makanan & Minuman', 'Teh Melati 100 g', 'Teh melati wangi, cocok diseduh hangat maupun dingin.', 28000, 80, 'tampil'],
            ['siti@kampus.test',  'Fashion',            'Tote Bag Kanvas', 'Tote bag kanvas sablon manual, muat laptop 14 inci.', 45000, 25, 'tampil'],
            ['siti@kampus.test',  'Kerajinan',          'Gantungan Kunci Rajut', 'Dirajut tangan, tersedia banyak warna.', 15000, 100, 'tampil'],
            ['budi@kampus.test',  'Buku & Alat Tulis',  'Modul Pemrograman Web', 'Ringkasan materi CodeIgniter 4 dan latihan soal.', 35000, 60, 'tampil'],
            ['dika@kampus.test',  'Elektronik',         'Charger USB-C 20W', 'Charger cepat, garansi toko 6 bulan.', 120000, 15, 'draft'],
        ];

        foreach ($data as [$email, $namaKat, $nama, $desk, $harga, $stok, $status]) {
            $this->db->table('produk')->insert([
                'user_id'     => $user[$email] ?? null,
                'kategori_id' => $kat[$namaKat] ?? null,
                'nama'        => $nama,
                'deskripsi'   => $desk,
                'harga'       => $harga,
                'stok'        => $stok,
                'status'      => $status,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }
    }
}
