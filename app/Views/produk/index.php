<?= $this->extend('layouts/main') ?>
<?= $this->section('judul') ?>Produk<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<h1>Koleksi Merchandise</h1>
<p class="muted">Semua pengunjung dapat melihat koleksi ini tanpa login.</p>

<form class="filter" method="get" action="<?= base_url('produk') ?>">
    <input type="search" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Cari nama atau deskripsi produk...">
    <select name="kategori">
        <option value="">Semua kategori</option>
        <?php foreach ($kategori as $k): ?>
            <option value="<?= $k['id'] ?>" <?= (int) $kategoriId === (int) $k['id'] ? 'selected' : '' ?>><?= esc($k['nama']) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn" type="submit">Cari</button>
    <?php if ($q !== '' || $kategoriId): ?><a class="btn btn-sekunder" href="<?= base_url('produk') ?>">Reset</a><?php endif; ?>
</form>

<?php if ($produk === []): ?>
    <div class="panel-box kosong">Tidak ada produk yang cocok.</div>
<?php else: ?>
    <div class="grid">
        <?php foreach ($produk as $p): ?>
            <?= view('partials/kartu_produk', ['p' => $p]) ?>
        <?php endforeach; ?>
    </div>
    <?= $pager->links() ?>
<?php endif; ?>
<?= $this->endSection() ?>
