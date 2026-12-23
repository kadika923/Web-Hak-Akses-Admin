<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/** Isi/ perbarui teks website bertema Toko Merchandise Kampus (upsert). */
class PengaturanSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'nama_situs'    => 'Merch Kampus',
            'tagline'       => 'Toko merchandise resmi dan karya kreatif civitas kampus',
            'hero_judul'    => 'Bawa pulang kebanggaan kampusmu',
            'hero_teks'     => 'Kaos, hoodie, tote bag, tumbler, dan banyak lagi. Lihat koleksinya tanpa perlu akun, atau daftar untuk menjual merchandise buatanmu sendiri.',
            'email_kontak'  => 'admin@kampus.test',
            'telepon'       => '0812-3456-7890',
            'alamat'        => 'Gedung Rektorat Lt. 1, Kampus Utama',
            'footer'        => '© Merch Kampus. Tugas UAS Pemrograman Web.',
            'tentang_judul' => 'Tentang Merch Kampus',
            'tentang_isi'   => "Merch Kampus adalah toko merchandise online milik civitas kampus. Kami memajang kaos angkatan, hoodie, tote bag, tumbler, dan berbagai suvenir bertema kampus dalam satu etalase.\n\nSiapa pun dapat melihat koleksi tanpa login. Mahasiswa yang mendaftar dapat menjual merchandise buatannya sendiri, sedangkan admin mengelola seluruh isi website.",
            'visi'          => 'Menjadi pusat merchandise kampus yang membanggakan, mudah diakses, dan terpercaya.',
            'misi'          => "Menyediakan merchandise berkualitas dengan desain khas kampus.\nMemberi ruang bagi mahasiswa untuk berkarya dan berwirausaha.\nMenyediakan etalase online yang rapi, aman, dan mudah dipakai.",
        ];

        foreach ($data as $kunci => $nilai) {
            $this->db->table('pengaturan')->replace(['kunci' => $kunci, 'nilai' => $nilai]);
        }
        // Nilai 'registrasi_dibuka' sengaja tidak disentuh (pengaturan admin)
        if ($this->db->table('pengaturan')->where('kunci', 'registrasi_dibuka')->countAllResults() === 0) {
            $this->db->table('pengaturan')->insert(['kunci' => 'registrasi_dibuka', 'nilai' => '1']);
        }
    }
}
