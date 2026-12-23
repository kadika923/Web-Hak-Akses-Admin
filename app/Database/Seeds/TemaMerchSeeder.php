<?php

namespace App\Database\Seeds;

use App\Models\GaleriModel;
use App\Models\ProdukModel;
use CodeIgniter\Database\Seeder;

/**
 * SEKALI JALAN: mengganti isi website lama menjadi tema Toko Merchandise Kampus.
 * Menghapus SEMUA produk, kategori, dan foto galeri yang ada (beserta file
 * gambarnya), lalu mengisi ulang dengan data contoh bertema merchandise.
 * Akun pengguna TIDAK disentuh.
 *
 *   php spark db:seed TemaMerchSeeder
 */
class TemaMerchSeeder extends Seeder
{
    public function run()
    {
        foreach ($this->db->table('produk')->get()->getResultArray() as $p) {
            ProdukModel::hapusFile($p['gambar']);
        }
        foreach ($this->db->table('galeri')->get()->getResultArray() as $g) {
            GaleriModel::hapusFile($g['gambar']);
        }

        $this->db->table('produk')->emptyTable();
        $this->db->table('galeri')->emptyTable();
        $this->db->table('kategori')->emptyTable();

        $this->call('PengaturanSeeder');
        $this->call('KategoriSeeder');
        $this->call('ProdukSeeder');
        $this->call('GaleriSeeder');
    }
}
