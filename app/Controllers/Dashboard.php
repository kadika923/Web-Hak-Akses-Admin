<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\ProdukModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (adalah_admin()) {
            $users = new UserModel();

            return view('dashboard/admin', [
                'totalUser'     => (new UserModel())->countAllResults(),
                'totalAdmin'    => (new UserModel())->where('role', 'admin')->countAllResults(),
                'totalProduk'   => (new ProdukModel())->countAllResults(),
                'totalDraft'    => (new ProdukModel())->where('status', 'draft')->countAllResults(),
                'totalKategori' => (new KategoriModel())->countAllResults(),
                'userBaru'      => $users->orderBy('id', 'DESC')->findAll(5),
                'produkBaru'    => (new ProdukModel())->denganRelasi()->orderBy('produk.id', 'DESC')->findAll(5),
            ]);
        }

        $id = id_login();

        return view('dashboard/user', [
            'total'      => (new ProdukModel())->where('user_id', $id)->countAllResults(),
            'tampil'     => (new ProdukModel())->where('user_id', $id)->where('status', 'tampil')->countAllResults(),
            'draft'      => (new ProdukModel())->where('user_id', $id)->where('status', 'draft')->countAllResults(),
            'produkBaru' => (new ProdukModel())->denganRelasi()->where('produk.user_id', $id)
                ->orderBy('produk.id', 'DESC')->findAll(5),
        ]);
    }
}
