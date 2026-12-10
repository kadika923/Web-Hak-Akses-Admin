<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        foreach (['Makanan & Minuman' => 'Kuliner dan minuman kemasan', 'Fashion' => 'Pakaian dan aksesori', 'Kerajinan' => 'Produk buatan tangan', 'Elektronik' => 'Perangkat dan gadget', 'Buku & Alat Tulis' => 'Buku, modul, dan alat tulis'] as $nama => $desk) {
            if ($this->db->table('kategori')->where('nama', $nama)->countAllResults() === 0) {
                $this->db->table('kategori')->insert(['nama' => $nama, 'deskripsi' => $desk, 'created_at' => $now, 'updated_at' => $now]);
            }
        }
    }
}
