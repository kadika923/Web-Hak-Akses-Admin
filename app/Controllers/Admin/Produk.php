<?php

namespace App\Controllers\Admin;

use App\Controllers\ProdukSaya;

/** Admin mengelola SEMUA produk. Logikanya sama dengan ProdukSaya, tanpa batasan pemilik. */
class Produk extends ProdukSaya
{
    protected string $basePath  = 'admin/produk';
    protected bool   $modeAdmin = true;
}
