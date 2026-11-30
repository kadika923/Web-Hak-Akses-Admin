<?= $this->extend('layouts/main') ?>
<?= $this->section('judul') ?>403<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<h1>403 - Akses Ditolak</h1>
<p>Akun Anda tidak memiliki hak untuk membuka halaman ini.</p>
<a href="/dashboard">Kembali ke Dashboard</a>
<?= $this->endSection() ?>