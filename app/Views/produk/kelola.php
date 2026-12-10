<?= $this->extend('layouts/panel') ?>
<?= $this->section('judul') ?><?= $modeAdmin ? 'Kelola Semua Produk' : 'Produk Saya' ?><?= $this->endSection() ?>
<?= $this->section('heading') ?><?= $modeAdmin ? 'Kelola Semua Produk' : 'Produk Saya' ?><?= $this->endSection() ?>
<?= $this->section('sub') ?><?= $modeAdmin ? 'Admin dapat mengubah atau menghapus produk siapa pun' : 'Tambah, ubah, dan hapus produk milik Anda' ?><?= $this->endSection() ?>
<?= $this->section('aksi') ?><a class="btn" href="<?= base_url($basePath . '/tambah') ?>">+ Tambah Produk</a><?= $this->endSection() ?>
<?= $this->section('isi') ?>
<form class="filter" method="get" action="<?= base_url($basePath) ?>">
    <input type="search" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Cari produk...">
    <button class="btn" type="submit">Cari</button>
    <?php if ($q !== ''): ?><a class="btn btn-sekunder" href="<?= base_url($basePath) ?>">Reset</a><?php endif; ?>
</form>

<div class="tabel-wrap">
<table>
    <tr><th></th><th>Nama</th><?php if ($modeAdmin): ?><th>Pemilik</th><?php endif; ?><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr>
    <?php if ($produk === []): ?>
        <tr><td colspan="8" class="kosong">Belum ada produk.</td></tr>
    <?php endif; ?>
    <?php foreach ($produk as $p): ?>
    <tr>
        <td><?php if ($p['gambar']): ?><img class="thumb" src="<?= esc(url_gambar($p['gambar']), 'attr') ?>" alt=""><?php else: ?><span class="thumb"><?= esc(inisial($p['nama'])) ?></span><?php endif; ?></td>
        <td><a href="<?= base_url('produk/' . $p['id']) ?>"><?= esc($p['nama']) ?></a></td>
        <?php if ($modeAdmin): ?><td><?= esc($p['pemilik'] ?? '-') ?></td><?php endif; ?>
        <td><?= esc($p['kategori_nama'] ?? '-') ?></td>
        <td><?= rupiah($p['harga']) ?></td>
        <td><?= (int) $p['stok'] ?></td>
        <td><span class="lencana <?= esc($p['status'], 'attr') ?>"><?= esc($p['status']) ?></span></td>
        <td class="aksi">
            <a class="btn btn-sekunder btn-kecil" href="<?= base_url($basePath . '/' . $p['id'] . '/edit') ?>">Edit</a>
            <form action="<?= base_url($basePath . '/' . $p['id'] . '/hapus') ?>" method="post"
                  data-konfirmasi="Hapus produk &quot;<?= esc($p['nama'], 'attr') ?>&quot;? Tindakan ini tidak dapat dibatalkan.">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-bahaya btn-kecil">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
<?= $pager->links() ?>
<?= $this->endSection() ?>
