<?= $this->extend('layouts/main') ?>
<?= $this->section('judul') ?>Login<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<h1>Login</h1>
<form action="/login" method="post" class="kotak">
    <?= csrf_field() ?>
    <label>Email</label>
    <input type="email" name="email" value="<?= esc(old('email')) ?>" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <button type="submit">Masuk</button>
</form>
<p>Belum punya akun? <a href="/register">Daftar</a></p>
<?= $this->endSection() ?>