<?php $edit = $k !== null; ?>
<?= $this->extend('layouts/panel') ?>
<?= $this->section('judul') ?><?= $edit ? 'Edit Kategori' : 'Tambah Kategori' ?><?= $this->endSection() ?>
<?= $this->section('heading') ?><?= $edit ? 'Edit Kategori' : 'Tambah Kategori' ?><?= $this->endSection() ?>
<?= $this->section('sub') ?>Kategori dipakai pada form produk<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<form action="<?= $edit ? base_url('admin/kategori/' . $k['id'] . '/update') : base_url('admin/kategori/simpan') ?>" method="post" class="panel-box" style="max-width:560px">
    <?= csrf_field() ?>
    <label for="nama">Nama kategori</label>
    <input id="nama" name="nama" value="<?= esc(old('nama', $edit ? $k['nama'] : '', false), 'attr') ?>" required maxlength="80">
    <label for="deskripsi">Deskripsi singkat</label>
    <input id="deskripsi" name="deskripsi" value="<?= esc(old('deskripsi', $edit ? ($k['deskripsi'] ?? '') : '', false), 'attr') ?>" maxlength="255">
    <div class="aksi-form">
        <button type="submit" class="btn"><?= $edit ? 'Simpan Perubahan' : 'Simpan Kategori' ?></button>
        <button type="submit" name="aksi" value="batal" formnovalidate class="btn btn-sekunder">Batal</button>
    </div>
</form>
<?= $this->endSection() ?>
