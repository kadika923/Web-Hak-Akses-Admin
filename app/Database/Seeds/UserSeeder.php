<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $model = new \App\Models\UserModel();

        // PERHATIAN: jangan pakai insertBatch() di sini. insertBatch() TIDAK
        // menjalankan callback beforeInsert, sehingga password tersimpan polos.
        $akun = [
            ['nama' => 'Admin Katalog',  'email' => 'admin@kampus.test', 'password' => 'admin123',  'role' => 'admin'],
            ['nama' => 'Budi Mahasiswa', 'email' => 'budi@kampus.test',  'password' => 'budi12345', 'role' => 'user'],
        ];
        foreach ($akun as $a) {
            $model->insert($a);
        }
    }
}