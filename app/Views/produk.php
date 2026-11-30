<?= $this->extend('layouts/main') ?>
<?= $this->section('judul') ?>Produk<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<h1>Daftar Produk</h1>
<table>
    <tr><th>No</th><th>Nama</th><th>Harga</th><th>Aksi</th></tr>
    <?php foreach ($produk as $p): ?>
    <tr>
        <td><?= $p['id'] ?></td>
        <td><?= esc($p['nama']) ?></td>
        <td><?= number_format($p['harga'], 0, ',', '.') ?></td>
        <td>
            <?php if (session()->get('role') === 'admin'): ?>
                <form action="/produk/hapus/<?= $p['id'] ?>" method="post" style="display:inline">
                    <?= csrf_field() ?>
                    <button type="submit" style="margin:0;padding:2px 8px">Hapus</button>
                </form>
            <?php else: ?>
                -
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?= $this->endSection() ?>