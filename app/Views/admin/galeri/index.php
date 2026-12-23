<?= $this->extend('layouts/panel') ?>
<?= $this->section('judul') ?>Galeri Foto<?= $this->endSection() ?>
<?= $this->section('heading') ?>Galeri Foto<?= $this->endSection() ?>
<?= $this->section('sub') ?>Foto yang tampil di halaman Galeri publik<?= $this->endSection() ?>
<?= $this->section('aksi') ?><a class="btn" href="<?= base_url('admin/galeri/tambah') ?>">+ Tambah Foto</a><?= $this->endSection() ?>
<?= $this->section('isi') ?>
<div class="tabel-wrap">
<table>
    <tr><th>Foto</th><th>Judul</th><th>Keterangan</th><th>Aksi</th></tr>
    <?php if ($foto === []): ?><tr><td colspan="4" class="kosong">Belum ada foto.</td></tr><?php endif; ?>
    <?php foreach ($foto as $f): ?>
    <tr>
        <td><img class="thumb" src="<?= esc(base_url('uploads/galeri/' . rawurlencode($f['gambar'])), 'attr') ?>" alt=""></td>
        <td><?= esc($f['judul']) ?></td>
        <td><?= esc($f['keterangan'] ?? '-') ?></td>
        <td class="aksi">
            <a class="btn btn-sekunder btn-kecil" href="<?= base_url('admin/galeri/' . $f['id'] . '/edit') ?>">Edit</a>
            <form action="<?= base_url('admin/galeri/' . $f['id'] . '/hapus') ?>" method="post"
                  data-konfirmasi="Hapus foto &quot;<?= esc($f['judul'], 'attr') ?>&quot; dari galeri?">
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
