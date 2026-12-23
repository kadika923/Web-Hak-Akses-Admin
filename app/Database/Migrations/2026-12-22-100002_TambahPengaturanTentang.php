<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TambahPengaturanTentang extends Migration
{
    public function up()
    {
        // INSERT IGNORE: aman bila kunci sudah ada
        $this->db->table('pengaturan')->ignore(true)->insertBatch([
            ['kunci' => 'tentang_judul', 'nilai' => 'Tentang Merch Kampus'],
            ['kunci' => 'tentang_isi',   'nilai' => "Merch Kampus adalah toko merchandise online milik civitas kampus. Kami memajang kaos angkatan, hoodie, tote bag, tumbler, dan berbagai suvenir bertema kampus dalam satu etalase.

Siapa pun dapat melihat koleksi tanpa login. Mahasiswa yang mendaftar dapat menjual merchandise buatannya sendiri, sedangkan admin mengelola seluruh isi website."],
            ['kunci' => 'visi',          'nilai' => 'Menjadi pusat merchandise kampus yang membanggakan, mudah diakses, dan terpercaya.'],
            ['kunci' => 'misi',          'nilai' => "Menyediakan merchandise berkualitas dengan desain khas kampus.
Memberi ruang bagi mahasiswa untuk berkarya dan berwirausaha.
Menyediakan etalase online yang rapi, aman, dan mudah dipakai."],
        ]);
    }

    public function down()
    {
        $this->db->table('pengaturan')->whereIn('kunci', ['tentang_judul', 'tentang_isi', 'visi', 'misi'])->delete();
    }
}
