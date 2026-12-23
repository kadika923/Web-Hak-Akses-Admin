<?= $this->extend('layouts/panel') ?>
<?= $this->section('judul') ?>Pengaturan Website<?= $this->endSection() ?>
<?= $this->section('heading') ?>Pengaturan Website<?= $this->endSection() ?>
<?= $this->section('sub') ?>Identitas, teks beranda, dan kontak yang tampil di website<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<?php $f = static fn (string $k) => old($k, $v[$k] ?? '', false); ?>
<form action="<?= base_url('admin/pengaturan/update') ?>" method="post" class="panel-box" style="max-width:720px">
    <?= csrf_field() ?>
    <label for="nama_situs">Nama website</label>
    <input id="nama_situs" name="nama_situs" value="<?= esc($f('nama_situs'), 'attr') ?>" required maxlength="80">
    <label for="tagline">Tagline</label>
    <input id="tagline" name="tagline" value="<?= esc($f('tagline'), 'attr') ?>" maxlength="150">

    <h2 style="margin-top:20px">Beranda</h2>
    <label for="hero_judul">Judul utama</label>
    <input id="hero_judul" name="hero_judul" value="<?= esc($f('hero_judul'), 'attr') ?>" required maxlength="120">
    <label for="hero_teks">Teks pengantar</label>
    <textarea id="hero_teks" name="hero_teks" maxlength="300"><?= esc($f('hero_teks')) ?></textarea>

    <h2 style="margin-top:20px">Halaman Tentang Kami</h2>
    <label for="tentang_judul">Judul halaman</label>
    <input id="tentang_judul" name="tentang_judul" value="<?= esc($f('tentang_judul'), 'attr') ?>" required maxlength="100">
    <label for="tentang_isi">Isi (pisahkan paragraf dengan baris kosong)</label>
    <textarea id="tentang_isi" name="tentang_isi" maxlength="3000" style="min-height:150px"><?= esc($f('tentang_isi')) ?></textarea>
    <label for="visi">Visi</label>
    <textarea id="visi" name="visi" maxlength="500" style="min-height:70px"><?= esc($f('visi')) ?></textarea>
    <label for="misi">Misi (satu butir per baris)</label>
    <textarea id="misi" name="misi" maxlength="1000"><?= esc($f('misi')) ?></textarea>

    <h2 style="margin-top:20px">Kontak &amp; footer</h2>
    <div class="baris2">
        <div><label for="email_kontak">Email kontak</label>
            <input id="email_kontak" type="email" name="email_kontak" value="<?= esc($f('email_kontak'), 'attr') ?>"></div>
        <div><label for="telepon">Telepon</label>
            <input id="telepon" name="telepon" value="<?= esc($f('telepon'), 'attr') ?>" maxlength="30"></div>
    </div>
    <label for="alamat">Alamat</label>
    <input id="alamat" name="alamat" value="<?= esc($f('alamat'), 'attr') ?>" maxlength="200">
    <label for="footer">Teks footer</label>
    <input id="footer" name="footer" value="<?= esc($f('footer'), 'attr') ?>" maxlength="200">

    <h2 style="margin-top:20px">Akses</h2>
    <label class="cek"><input type="checkbox" name="registrasi_dibuka" value="1" <?= $v['registrasi_dibuka'] === '1' ? 'checked' : '' ?>> Izinkan pendaftaran akun baru oleh tamu</label>

    <div class="aksi-form">
        <button type="submit" class="btn">Simpan Pengaturan</button>
        <button type="submit" name="aksi" value="batal" formnovalidate class="btn btn-sekunder">Batal</button>
    </div>
</form>
<?= $this->endSection() ?>
