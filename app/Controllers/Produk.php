<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\ProdukModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Katalog PUBLIK: bisa dilihat tamu tanpa login. */
class Produk extends BaseController
{
    public function index()
    {
        $q          = trim((string) $this->request->getGet('q'));
        $kategoriId = (int) $this->request->getGet('kategori');

        $model  = new ProdukModel();
        $produk = $model->denganRelasi()->publik()->cari($q, $kategoriId ?: null)
            ->orderBy('produk.id', 'DESC')->paginate(9);

        return view('produk/index', [
            'produk'     => $produk,
            'pager'      => $model->pager,
            'kategori'   => (new KategoriModel())->orderBy('nama')->findAll(),
            'q'          => $q,
            'kategoriId' => $kategoriId,
        ]);
    }

    public function detail(int $id)
    {
        $p = (new ProdukModel())->denganRelasi()->where('produk.id', $id)->first();

        if ($p === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        // Draft hanya boleh dilihat pemiliknya dan admin
        $pemilik = sudah_login() && (int) $p['user_id'] === id_login();
        if ($p['status'] !== 'tampil' && ! $pemilik && ! adalah_admin()) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('produk/detail', ['p' => $p, 'pemilik' => $pemilik]);
    }
}
