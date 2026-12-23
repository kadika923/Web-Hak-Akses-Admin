<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ====================================================================
// PUBLIK — bisa dilihat siapa saja (tamu)
// ====================================================================
$routes->get('/', 'Home::index');
$routes->get('tentang', 'Halaman::tentang');
$routes->get('galeri', 'Halaman::galeri');
$routes->get('produk', 'Produk::index');
$routes->get('produk/(:num)', 'Produk::detail/$1');

// ====================================================================
// TAMU saja (belum login): login & register
// ====================================================================
$routes->group('', ['filter' => 'guest'], static function ($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::attempt');
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::store');
});

// ====================================================================
// HARUS LOGIN (user maupun admin)
// ====================================================================
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->post('logout', 'Auth::logout');
    $routes->get('dashboard', 'Dashboard::index');

    // Profil (CRUD): lihat -> form edit -> simpan/batal -> hapus akun
    $routes->get('profil', 'Profil::index');
    $routes->get('profil/edit', 'Profil::edit');
    $routes->post('profil/update', 'Profil::update');
    $routes->post('profil/hapus', 'Profil::hapus');

    // Produk milik sendiri (CRUD)
    $routes->get('saya/produk', 'ProdukSaya::index');
    $routes->get('saya/produk/tambah', 'ProdukSaya::tambah');
    $routes->post('saya/produk/simpan', 'ProdukSaya::simpan');
    $routes->get('saya/produk/(:num)/edit', 'ProdukSaya::edit/$1');
    $routes->post('saya/produk/(:num)/update', 'ProdukSaya::update/$1');
    $routes->post('saya/produk/(:num)/hapus', 'ProdukSaya::hapus/$1');
});

// ====================================================================
// KHUSUS ADMIN
// ====================================================================
$routes->group('admin', ['filter' => ['auth', 'role:admin']], static function ($routes) {
    // CRUD pengguna
    $routes->get('pengguna', 'Admin\Pengguna::index');
    $routes->get('pengguna/tambah', 'Admin\Pengguna::tambah');
    $routes->post('pengguna/simpan', 'Admin\Pengguna::simpan');
    $routes->get('pengguna/(:num)/edit', 'Admin\Pengguna::edit/$1');
    $routes->post('pengguna/(:num)/update', 'Admin\Pengguna::update/$1');
    $routes->post('pengguna/(:num)/hapus', 'Admin\Pengguna::hapus/$1');

    // CRUD semua produk
    $routes->get('produk', 'Admin\Produk::index');
    $routes->get('produk/tambah', 'Admin\Produk::tambah');
    $routes->post('produk/simpan', 'Admin\Produk::simpan');
    $routes->get('produk/(:num)/edit', 'Admin\Produk::edit/$1');
    $routes->post('produk/(:num)/update', 'Admin\Produk::update/$1');
    $routes->post('produk/(:num)/hapus', 'Admin\Produk::hapus/$1');

    // CRUD kategori
    $routes->get('kategori', 'Admin\Kategori::index');
    $routes->get('kategori/tambah', 'Admin\Kategori::tambah');
    $routes->post('kategori/simpan', 'Admin\Kategori::simpan');
    $routes->get('kategori/(:num)/edit', 'Admin\Kategori::edit/$1');
    $routes->post('kategori/(:num)/update', 'Admin\Kategori::update/$1');
    $routes->post('kategori/(:num)/hapus', 'Admin\Kategori::hapus/$1');

    // CRUD galeri foto
    $routes->get('galeri', 'Admin\Galeri::index');
    $routes->get('galeri/tambah', 'Admin\Galeri::tambah');
    $routes->post('galeri/simpan', 'Admin\Galeri::simpan');
    $routes->get('galeri/(:num)/edit', 'Admin\Galeri::edit/$1');
    $routes->post('galeri/(:num)/update', 'Admin\Galeri::update/$1');
    $routes->post('galeri/(:num)/hapus', 'Admin\Galeri::hapus/$1');

    // Pengaturan website
    $routes->get('pengaturan', 'Admin\Pengaturan::index');
    $routes->post('pengaturan/update', 'Admin\Pengaturan::update');
});
