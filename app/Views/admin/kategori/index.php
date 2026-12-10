<?= $this->extend('layouts/panel') ?>
<?= $this->section('judul') ?>Kategori<?= $this->endSection() ?>
<?= $this->section('heading') ?>Kategori Produk<?= $this->endSection() ?>
<?= $this->section('sub') ?>Pengelompokan produk di katalog<?= $this->endSection() ?>
<?= $this->section('aksi') ?><a class="btn" href="<?= base_url('admin/kategori/tambah') ?>">+ Tambah Kategori</a><?= $this->endSection() ?>
<?= $this->section('isi') ?>
<div class="tabel-wrap">
<table>
    <tr><th>Nama</th><th>Deskripsi</th><th>Jumlah produk</th><th>Aksi</th></tr>
    <?php if ($kategori === []): ?><tr><td colspan="4" class="kosong">Belum ada kategori.</td></tr><?php endif; ?>
    <?php foreach ($kategori as $k): ?>
    <tr>
        <td><?= esc($k['nama']) ?></td>
        <td><?= esc($k['deskripsi'] ?? '-') ?></td>
        <td><?= (int) $k['jumlah'] ?></td>
        <td class="aksi">
            <a class="btn btn-sekunder btn-kecil" href="<?= base_url('admin/kategori/' . $k['id'] . '/edit') ?>">Edit</a>
            <form action="<?= base_url('admin/kategori/' . $k['id'] . '/hapus') ?>" method="post"
                  data-konfirmasi="Hapus kategori &quot;<?= esc($k['nama'], 'attr') ?>&quot;? <?= (int) $k['jumlah'] ?> produk di dalamnya akan menjadi tanpa kategori.">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-bahaya btn-kecil">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
<?= $this->endSection() ?>
