<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class BuatPengaturan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'kunci' => ['type' => 'VARCHAR', 'constraint' => 50],
            'nilai' => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('kunci', true);
        $this->forge->createTable('pengaturan');

        $this->db->table('pengaturan')->insertBatch([
            ['kunci' => 'nama_situs',        'nilai' => 'Merch Kampus'],
            ['kunci' => 'tagline',           'nilai' => 'Toko merchandise resmi dan karya kreatif civitas kampus'],
            ['kunci' => 'hero_judul',        'nilai' => 'Bawa pulang kebanggaan kampusmu'],
            ['kunci' => 'hero_teks',         'nilai' => 'Kaos, hoodie, tote bag, tumbler, dan banyak lagi. Lihat koleksinya tanpa perlu akun, atau daftar untuk menjual merchandise buatanmu sendiri.'],
            ['kunci' => 'email_kontak',      'nilai' => 'admin@kampus.test'],
            ['kunci' => 'telepon',           'nilai' => '0812-3456-7890'],
            ['kunci' => 'alamat',            'nilai' => 'Gedung Rektorat Lt. 1, Kampus Utama'],
            ['kunci' => 'footer',            'nilai' => '© Merch Kampus. Tugas UAS Pemrograman Web.'],
            ['kunci' => 'registrasi_dibuka', 'nilai' => '1'],
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('pengaturan');
    }
}
