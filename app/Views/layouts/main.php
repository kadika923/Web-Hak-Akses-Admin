<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $this->renderSection('judul') ?> - <?= esc(pengaturan('nama_situs', 'Merch Kampus')) ?></title>
<link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body>
<?php $uri = service('request')->getUri()->getSegment(1); ?>
<header class="nav">
    <div class="wadah">
        <a class="merek" href="<?= base_url() ?>"><?= esc(pengaturan('nama_situs', 'Merch Kampus')) ?></a>
        <a href="<?= base_url() ?>" class="<?= $uri === '' ? 'aktif' : '' ?>">Beranda</a>
        <a href="<?= base_url('tentang') ?>" class="<?= $uri === 'tentang' ? 'aktif' : '' ?>">Tentang Kami</a>
        <a href="<?= base_url('produk') ?>" class="<?= $uri === 'produk' ? 'aktif' : '' ?>">Produk</a>
        <a href="<?= base_url('galeri') ?>" class="<?= $uri === 'galeri' ? 'aktif' : '' ?>">Galeri</a>
        <span class="kanan">
            <?php if (sudah_login()): ?>
                <a href="<?= base_url('dashboard') ?>">Dashboard</a>
                <form action="<?= base_url('logout') ?>" method="post" style="display:inline"><?= csrf_field() ?>
                    <button type="submit" class="btn btn-bahaya btn-kecil">Logout</button></form>
            <?php else: ?>
                <a href="<?= base_url('login') ?>">Masuk</a>
                <a href="<?= base_url('register') ?>" class="btn btn-kecil">Daftar</a>
            <?php endif; ?>
        </span>
    </div>
</header>

<?= $this->renderSection('hero') ?>

<main class="wadah bagian">
    <?= $this->renderSection('isi') ?>
</main>

<footer class="footer">
    <div class="wadah">
        <span><?= esc(pengaturan('footer')) ?></span>
        <span><?= esc(pengaturan('email_kontak')) ?> · <?= esc(pengaturan('telepon')) ?></span>
    </div>
</footer>
<?= view('partials/notif') ?>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>
</html>
