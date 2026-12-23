<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $this->renderSection('judul') ?> - <?= esc(pengaturan('nama_situs', 'Merch Kampus')) ?></title>
<link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<?php
$uri = uri_string();
$menu = static function (string $path, string $label, bool $persis = false) use ($uri): string {
    $aktif = $persis ? ($uri === $path) : ($uri === $path || str_starts_with($uri, $path . '/'));
    return '<a class="m' . ($aktif ? ' aktif' : '') . '" href="' . base_url($path) . '">' . esc($label) . '</a>';
};
?>
<div class="app">
    <aside class="sisi" id="sisi">
        <a class="merek" href="<?= base_url() ?>"><?= esc(pengaturan('nama_situs', 'Merch Kampus')) ?></a>

        <?= $menu('dashboard', 'Dashboard', true) ?>
        <?= $menu('profil', 'Profil Saya') ?>
        <?= $menu('saya/produk', 'Produk Saya') ?>

        <?php if (adalah_admin()): ?>
            <div class="judul-grup">Administrasi</div>
            <?= $menu('admin/pengguna', 'Kelola Pengguna') ?>
            <?= $menu('admin/produk', 'Kelola Semua Produk') ?>
            <?= $menu('admin/kategori', 'Kategori') ?>
            <?= $menu('admin/galeri', 'Galeri Foto') ?>
            <?php if (adalah_super()): ?>
                <?= $menu('admin/pengaturan', 'Pengaturan Website') ?>
            <?php endif; ?>
        <?php endif; ?>

        <div class="judul-grup">Website</div>
        <a class="m" href="<?= base_url() ?>">Lihat Beranda</a>
        <a class="m" href="<?= base_url('produk') ?>">Katalog Publik</a>
        <a class="m" href="<?= base_url('tentang') ?>">Tentang Kami</a>
        <a class="m" href="<?= base_url('galeri') ?>">Galeri</a>

        <div class="bawah">
            <div class="akun">
                <span class="avatar"><?= esc(inisial((string) session()->get('nama'))) ?></span>
                <div>
                    <?= esc(session()->get('nama')) ?>
                    <small><?= adalah_super() ? 'Admin Kampus' : esc(session()->get('role')) ?></small>
                </div>
            </div>
            <form action="<?= base_url('logout') ?>" method="post" data-konfirmasi="Yakin ingin keluar dari akun?">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-bahaya">Logout</button>
            </form>
        </div>
    </aside>

    <div class="utama">
        <div class="atas">
            <button type="button" class="btn btn-sekunder btn-kecil tombol-menu" id="tombol-menu">☰ Menu</button>
            <div class="judul">
                <h1><?= $this->renderSection('heading') ?></h1>
                <div class="muted"><?= $this->renderSection('sub') ?></div>
            </div>
            <div><?= $this->renderSection('aksi') ?></div>
        </div>
        <div class="konten">
            <?= $this->renderSection('isi') ?>
        </div>
    </div>
</div>
<?= view('partials/notif') ?>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>
</html>
