<?php
$edit = $p !== null;
$aksi = $edit ? base_url($basePath . '/' . $p['id'] . '/update') : base_url($basePath . '/simpan');
$nilai = static fn (string $k, $default = '') => old($k, $edit ? ($p[$k] ?? $default) : $default, false);
?>
<?= $this->extend('layouts/panel') ?>
<?= $this->section('judul') ?><?= $edit ? 'Edit Produk' : 'Tambah Produk' ?><?= $this->endSection() ?>
<?= $this->section('heading') ?><?= $edit ? 'Edit Produk' : 'Tambah Produk' ?><?= $this->endSection() ?>
<?= $this->section('sub') ?><?= $edit ? 'Ubah data produk lalu simpan' : 'Isi data produk baru' ?><?= $this->endSection() ?>
<?= $this->section('isi') ?>
<form action="<?= $aksi ?>" method="post" enctype="multipart/form-data" class="panel-box" style="max-width:720px">
    <?= csrf_field() ?>
    <label for="nama">Nama produk</label>
    <input id="nama" name="nama" value="<?= esc($nilai('nama'), 'attr') ?>" required maxlength="150">

    <div class="baris2">
        <div>
            <label for="kategori_id">Kategori</label>
            <select id="kategori_id" name="kategori_id">
                <option value="">— Tanpa kategori —</option>
                <?php foreach ($kategori as $k): ?>
                    <option value="<?= $k['id'] ?>" <?= (string) $nilai('kategori_id') === (string) $k['id'] ? 'selected' : '' ?>><?= esc($k['nama']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="tampil" <?= $nilai('status', 'tampil') === 'tampil' ? 'selected' : '' ?>>Tampil di publik</option>
                <option value="draft"  <?= $nilai('status', 'tampil') === 'draft'  ? 'selected' : '' ?>>Draft (disembunyikan)</option>
            </select>
        </div>
    </div>

    <div class="baris2">
        <div><label for="harga">Harga (Rp)</label>
            <input id="harga" type="number" min="0" name="harga" value="<?= esc($nilai('harga', 0), 'attr') ?>" required></div>
        <div><label for="stok">Stok</label>
            <input id="stok" type="number" min="0" name="stok" value="<?= esc($nilai('stok', 0), 'attr') ?>" required></div>
    </div>

    <label for="deskripsi">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" maxlength="2000"><?= esc($nilai('deskripsi')) ?></textarea>

    <label for="gambar">Gambar produk</label>
    <input id="gambar" type="file" name="gambar" accept="image/png,image/jpeg,image/webp">
    <div class="bantu">JPG, PNG, atau WEBP, maksimal 2 MB.<?= $edit ? ' Kosongkan bila tidak ingin mengganti gambar.' : '' ?></div>
    <img id="pratinjau" class="pratinjau" alt="Pratinjau" style="display:none">
    <?php if ($edit && $p['gambar']): ?>
        <img class="pratinjau" src="<?= esc(url_gambar($p['gambar']), 'attr') ?>" alt="Gambar saat ini">
        <label class="cek"><input type="checkbox" name="hapus_gambar" value="1"> Hapus gambar saat ini</label>
    <?php endif; ?>

    <div class="aksi-form">
        <button type="submit" class="btn"><?= $edit ? 'Simpan Perubahan' : 'Simpan Produk' ?></button>
        <button type="submit" name="aksi" value="batal" formnovalidate class="btn btn-sekunder">Batal</button>
    </div>
</form>
<?= $this->endSection() ?>
