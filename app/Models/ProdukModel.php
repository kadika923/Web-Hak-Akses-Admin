<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table         = 'produk';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'kategori_id', 'nama', 'deskripsi', 'harga', 'stok', 'gambar', 'status'];
    protected $useTimestamps = true;

    /** Tambahkan nama kategori & nama pemilik. */
    public function denganRelasi(): static
    {
        return $this->select('produk.*, kategori.nama AS kategori_nama, users.nama AS pemilik, users.no_hp AS pemilik_hp')
            ->join('kategori', 'kategori.id = produk.kategori_id', 'left')
            ->join('users', 'users.id = produk.user_id', 'left');
    }

    /** Hanya produk yang tampil untuk publik. */
    public function publik(): static
    {
        return $this->where('produk.status', 'tampil');
    }

    /** Filter pencarian kata kunci + kategori (keduanya opsional). */
    public function cari(?string $q, ?int $kategoriId): static
    {
        if ($q !== null && $q !== '') {
            $this->groupStart()
                ->like('produk.nama', $q)
                ->orLike('produk.deskripsi', $q)
                ->groupEnd();
        }
        if ($kategoriId) {
            $this->where('produk.kategori_id', $kategoriId);
        }
        return $this;
    }

    /** Hapus file gambar dari disk (aman terhadap path traversal). */
    public static function hapusFile(?string $nama): void
    {
        if (! $nama) {
            return;
        }
        $path = FCPATH . 'uploads/produk/' . basename($nama);
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
