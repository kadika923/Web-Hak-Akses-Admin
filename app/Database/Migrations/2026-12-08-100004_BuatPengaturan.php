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
            ['kunci' => 'nama_situs',        'nilai' => 'Katalog Produk Kampus'],
            ['kunci' => 'tagline',           'nilai' => 'Etalase produk karya mahasiswa dan civitas kampus'],
            ['kunci' => 'hero_judul',        'nilai' => 'Temukan produk terbaik dari kampus kita'],
            ['kunci' => 'hero_teks',         'nilai' => 'Jelajahi katalog tanpa perlu akun. Daftar gratis untuk memajang produk Anda sendiri.'],
            ['kunci' => 'email_kontak',      'nilai' => 'admin@kampus.test'],
            ['kunci' => 'telepon',           'nilai' => '0812-3456-7890'],
            ['kunci' => 'alamat',            'nilai' => 'Gedung Rektorat Lt. 1, Kampus Utama'],
            ['kunci' => 'footer',            'nilai' => '© Katalog Produk Kampus. Tugas UAS Pemrograman Web.'],
            ['kunci' => 'registrasi_dibuka', 'nilai' => '1'],
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('pengaturan');
    }
}
