<?php

namespace App\Controllers;

use App\Models\GaleriModel;

/** Halaman publik statis: Tentang Kami dan Galeri. */
class Halaman extends BaseController
{
    public function tentang()
    {
        return view('halaman/tentang');
    }

    public function galeri()
    {
        $model = new GaleriModel();

        return view('halaman/galeri', [
            'foto'  => $model->orderBy('id', 'DESC')->paginate(12),
            'pager' => $model->pager,
        ]);
    }
}
