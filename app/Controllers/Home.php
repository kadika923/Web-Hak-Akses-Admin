<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use App\Models\UserModel;

class Home extends BaseController
{
    public function index(): string
    {
        $terbaru = (new ProdukModel())->denganRelasi()->publik()
            ->orderBy('produk.id', 'DESC')->findAll(6);

        return view('home', [
            'terbaru'     => $terbaru,
            'jumlahProduk' => (new ProdukModel())->publik()->countAllResults(),
            'jumlahUser'   => (new UserModel())->countAllResults(),
        ]);
    }
}
