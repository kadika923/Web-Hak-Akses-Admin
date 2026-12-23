<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run()
    {
        $now  = date('Y-m-d H:i:s');
        $data = [
            'Pakaian'        => 'Kaos, hoodie, dan jaket',
            'Tas'            => 'Tote bag dan tas kampus',
            'Aksesori'       => 'Topi, gantungan kunci, pin, dan stiker',
            'Alat Tulis'     => 'Notebook, pulpen, dan buku catatan',
            'Peralatan Minum' => 'Tumbler dan botol minum',
        ];
        foreach ($data as $nama => $deskripsi) {
            if ($this->db->table('kategori')->where('nama', $nama)->countAllResults() === 0) {
                $this->db->table('kategori')->insert(['nama' => $nama, 'deskripsi' => $deskripsi, 'created_at' => $now, 'updated_at' => $now]);
            }
        }
    }
}
