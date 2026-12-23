<?php

namespace App\Models;

use CodeIgniter\Model;

class GaleriModel extends Model
{
    protected $table         = 'galeri';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['judul', 'keterangan', 'gambar'];
    protected $useTimestamps = true;

    public static function hapusFile(?string $nama): void
    {
        if (! $nama) {
            return;
        }
        $path = FCPATH . 'uploads/galeri/' . basename($nama);
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
