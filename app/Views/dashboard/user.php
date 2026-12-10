<?= $this->extend('layouts/panel') ?>
<?= $this->section('judul') ?>Dashboard<?= $this->endSection() ?>
<?= $this->section('heading') ?>Halo, <?= esc(session()->get('nama')) ?> 👋<?= $this->endSection() ?>
<?= $this->section('sub') ?>Ringkasan aktivitas akun Anda<?= $this->endSection() ?>
<?= $this->section('aksi') ?><a class="btn" href="<?= base_url('saya/produk/tambah') ?>">+ Tambah Produk</a><?= $this->endSection() ?>
<?= $this->section('isi') ?>
<div class="kartu-stat">
    <div class="stat"><b><?= (int) $total ?></b><span>Total produk saya</span></div>
    <div class="stat"><b><?= (int) $tampil ?></b><span>Tampil di publik</span></div>
    <div class="stat"><b><?= (int) $draft ?></b><span>Draft</span></div>
</div>

<div class="dua-kolom">
    <div class="panel-box">
        <h2>Produk terbaru saya</h2>
        <?php if ($produkBaru === []): ?>
            <p class="muted">Anda belum punya produk. <a href="<?= base_url('saya/produk/tambah') ?>">Tambah produk pertama</a>.</p>
        <?php else: ?>
            <table>
                <?php foreach ($produkBaru as $p): ?>
                <tr>
                    <td><a href="<?= base_url('saya/produk/' . $p['id'] . '/edit') ?>"><?= esc($p['nama']) ?></a></td>
                    <td><?= rupiah($p['harga']) ?></td>
                    <td><span class="lencana <?= esc($p['status'], 'attr') ?>"><?= esc($p['status']) ?></span></td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
    <div class="panel-box">
        <h2>Pintasan</h2>
        <p><a class="btn btn-sekunder" href="<?= base_url('profil') ?>">Lihat profil</a>
           <a class="btn btn-sekunder" href="<?= base_url('profil/edit') ?>">Edit profil</a></p>
        <p><a class="btn btn-sekunder" href="<?= base_url('saya/produk') ?>">Kelola produk saya</a>
           <a class="btn btn-sekunder" href="<?= base_url('produk') ?>">Lihat katalog publik</a></p>
    </div>
</div>
<?= $this->endSection() ?>
