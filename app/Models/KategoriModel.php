<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table         = 'kategori';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama', 'deskripsi'];
    protected $useTimestamps = true;

    /** Daftar kategori beserta jumlah produknya. */
    public function denganJumlah(): static
    {
        return $this->select(
            'kategori.*, (SELECT COUNT(*) FROM produk WHERE produk.kategori_id = kategori.id) AS jumlah',
            false
        );
    }
}
