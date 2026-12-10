<?= $this->extend('layouts/main') ?>
<?= $this->section('judul') ?>Masuk<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<div class="kotak-auth panel-box">
    <h1>Masuk</h1>
    <p class="muted">Masuk untuk mengelola profil dan produk Anda.</p>
    <form action="<?= base_url('login') ?>" method="post">
        <?= csrf_field() ?>
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="<?= esc(old('email', null, false), 'attr') ?>" required autofocus>
        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>
        <div class="aksi-form"><button type="submit" class="btn">Masuk</button></div>
    </form>
    <?php if (pengaturan('registrasi_dibuka', '1') === '1'): ?>
        <p>Belum punya akun? <a href="<?= base_url('register') ?>">Daftar</a></p>
    <?php endif; ?>
    <p class="muted">Atau <a href="<?= base_url('produk') ?>">lihat katalog sebagai tamu</a>.</p>
</div>
<?= $this->endSection() ?>
