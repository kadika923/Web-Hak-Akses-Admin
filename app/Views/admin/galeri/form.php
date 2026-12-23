<?php $edit = $g !== null; ?>
<?= $this->extend('layouts/panel') ?>
<?= $this->section('judul') ?><?= $edit ? 'Edit Foto' : 'Tambah Foto' ?><?= $this->endSection() ?>
<?= $this->section('heading') ?><?= $edit ? 'Edit Foto' : 'Tambah Foto' ?><?= $this->endSection() ?>
<?= $this->section('sub') ?>Foto galeri website<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<form action="<?= $edit ? base_url('admin/galeri/' . $g['id'] . '/update') : base_url('admin/galeri/simpan') ?>" method="post" enctype="multipart/form-data" class="panel-box" style="max-width:600px">
    <?= csrf_field() ?>
    <label for="judul">Judul foto</label>
    <input id="judul" name="judul" value="<?= esc(old('judul', $edit ? $g['judul'] : '', false), 'attr') ?>" required maxlength="100">
    <label for="keterangan">Keterangan</label>
    <input id="keterangan" name="keterangan" value="<?= esc(old('keterangan', $edit ? ($g['keterangan'] ?? '') : '', false), 'attr') ?>" maxlength="255">

    <label for="gambar">File gambar<?= $edit ? '' : ' (wajib)' ?></label>
    <input id="gambar" type="file" name="gambar" accept="image/png,image/jpeg,image/webp" <?= $edit ? '' : 'required' ?>>
    <div class="bantu">JPG, PNG, atau WEBP, maksimal 2 MB.<?= $edit ? ' Kosongkan bila tidak ingin mengganti foto.' : '' ?></div>
    <img id="pratinjau" class="pratinjau" alt="Pratinjau" style="display:none">
    <?php if ($edit): ?><img class="pratinjau" src="<?= esc(base_url('uploads/galeri/' . rawurlencode($g['gambar'])), 'attr') ?>" alt="Foto saat ini"><?php endif; ?>

    <div class="aksi-form">
        <button type="submit" class="btn"><?= $edit ? 'Simpan Perubahan' : 'Simpan Foto' ?></button>
        <button type="submit" name="aksi" value="batal" formnovalidate class="btn btn-sekunder">Batal</button>
    </div>
</form>
<?= $this->endSection() ?>
