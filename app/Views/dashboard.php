<?= $this->extend('layouts/main') ?>
<?= $this->section('judul') ?>Dashboard<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<h1>Dashboard</h1>
<p>Halo, <strong><?= esc(session()->get('nama')) ?></strong>.
   Role Anda: <span class="badge"><?= esc(session()->get('role')) ?></span></p>
<?php if (session()->get('role') === 'admin'): ?>
    <p>Sebagai admin, Anda dapat <a href="/admin/pengguna">mengelola pengguna</a>.</p>
<?php else: ?>
    <p>Anda dapat melihat <a href="/produk">daftar produk</a>.</p>
<?php endif; ?>
<?= $this->endSection() ?>