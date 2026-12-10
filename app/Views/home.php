<?= $this->extend('layouts/main') ?>
<?= $this->section('judul') ?>Beranda<?= $this->endSection() ?>

<?= $this->section('hero') ?>
<section class="hero">
    <div class="wadah">
        <h1><?= esc(pengaturan('hero_judul', 'Katalog Produk')) ?></h1>
        <p><?= esc(pengaturan('hero_teks')) ?></p>
        <div class="aksi">
            <a class="btn" href="<?= base_url('produk') ?>">Lihat Produk</a>
            <?php if (sudah_login()): ?>
                <a class="btn btn-sekunder" href="<?= base_url('dashboard') ?>">Ke Dashboard</a>
            <?php elseif (pengaturan('registrasi_dibuka', '1') === '1'): ?>
                <a class="btn btn-sekunder" href="<?= base_url('register') ?>">Daftar Gratis</a>
            <?php endif; ?>
        </div>
        <div class="statistik">
            <div><b><?= (int) $jumlahProduk ?></b>produk tampil</div>
            <div><b><?= (int) $jumlahUser ?></b>anggota</div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('isi') ?>
<h2>Produk Terbaru</h2>
<?php if ($terbaru === []): ?>
    <div class="panel-box kosong">Belum ada produk yang ditampilkan.</div>
<?php else: ?>
    <div class="grid">
        <?php foreach ($terbaru as $p): ?>
            <?= view('partials/kartu_produk', ['p' => $p]) ?>
        <?php endforeach; ?>
    </div>
    <p style="margin-top:18px"><a class="btn btn-sekunder" href="<?= base_url('produk') ?>">Lihat semua produk →</a></p>
<?php endif; ?>
<?= $this->endSection() ?>
