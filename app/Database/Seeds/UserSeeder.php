<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Memakai query builder + password_hash langsung supaya bisa mengisi
        // kolom is_super (yang sengaja tidak ada di allowedFields UserModel)
        // dan aman dijalankan berulang (upsert berdasarkan email).
        $akun = [
            // Admin Kampus: admin utama yang paten
            ['nama' => 'Admin Kampus',   'email' => 'admin@kampus.test', 'password' => 'admin123',  'role' => 'admin', 'is_super' => 1],
            // Admin biasa: tidak bisa mengubah/menghapus Admin Kampus
            ['nama' => 'Budi Mahasiswa', 'email' => 'budi@kampus.test',  'password' => 'budi12345', 'role' => 'admin', 'is_super' => 0],
            ['nama' => 'Dika Pratama',   'email' => 'dika@kampus.test',  'password' => 'dika12345', 'role' => 'admin', 'is_super' => 0],
            // User biasa
            ['nama' => 'Siti Aminah',    'email' => 'siti@kampus.test',  'password' => 'siti12345', 'role' => 'user',  'is_super' => 0],
        ];

        $tabel = $this->db->table('users');
        $now   = date('Y-m-d H:i:s');

        foreach ($akun as $a) {
            $a['password'] = password_hash($a['password'], PASSWORD_DEFAULT);
            $ada = $tabel->where('email', $a['email'])->get()->getRowArray();

            if ($ada) {
                $a['updated_at'] = $now;
                $this->db->table('users')->where('id', $ada['id'])->update($a);
            } else {
                $a['created_at'] = $a['updated_at'] = $now;
                $this->db->table('users')->insert($a);
            }
        }
    }
}
