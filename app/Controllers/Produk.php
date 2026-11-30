<?php

namespace App\Controllers;

class Produk extends BaseController
{
    public function index()
    {
        $produk = [
            ['id' => 1, 'nama' => 'Kopi Arabika 250 g', 'harga' => 65000],
            ['id' => 2, 'nama' => 'Teh Melati 100 g',   'harga' => 28000],
        ];

        return view('produk', ['produk' => $produk]);
    }

    public function hapus(int $id)
    {
        return redirect()->to('/produk')->with('success', "Produk #$id dihapus (simulasi).");
    }
}