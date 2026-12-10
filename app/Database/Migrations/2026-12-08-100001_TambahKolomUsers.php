<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TambahKolomUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'no_hp'    => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'email'],
            'bio'      => ['type' => 'TEXT', 'null' => true, 'after' => 'no_hp'],
            // 1 = Admin Kampus (admin utama). Tidak bisa diturunkan/dihapus siapa pun.
            'is_super' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'after' => 'role'],
        ]);

        // Jika database lama sudah punya admin@kampus.test, jadikan dia Admin Kampus
        $this->db->table('users')
            ->where('email', 'admin@kampus.test')
            ->update(['is_super' => 1, 'role' => 'admin', 'nama' => 'Admin Kampus']);
    }

    public function down()
    {
        $this->forge->dropColumn('users', ['no_hp', 'bio', 'is_super']);
    }
}
