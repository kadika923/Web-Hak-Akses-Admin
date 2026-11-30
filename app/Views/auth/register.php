<?= $this->extend('layouts/main') ?>
<?= $this->section('judul') ?>Daftar<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<h1>Daftar Akun</h1>
<form action="/register" method="post" class="kotak">
    <?= csrf_field() ?>
    <label>Nama</label>
    <input type="text" name="nama" value="<?= esc(old('nama')) ?>" required>
    <label>Email</label>
    <input type="email" name="email" value="<?= esc(old('email')) ?>" required>
    <label>Password (min. 8 karakter)</label>
    <input type="password" name="password" required>
    <label>Ulangi Password</label>
    <input type="password" name="password_confirm" required>
    <button type="submit">Daftar</button>
</form>
<p>Sudah punya akun? <a href="/login">Login</a></p>
<?= $this->endSection() ?>