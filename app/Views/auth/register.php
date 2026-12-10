<?= $this->extend('layouts/main') ?>
<?= $this->section('judul') ?>Daftar<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<div class="kotak-auth panel-box">
    <h1>Daftar Akun</h1>
    <p class="muted">Akun baru otomatis berperan sebagai <strong>user</strong>.</p>
    <form action="<?= base_url('register') ?>" method="post">
        <?= csrf_field() ?>
        <label for="nama">Nama lengkap</label>
        <input id="nama" type="text" name="nama" value="<?= esc(old('nama', null, false), 'attr') ?>" required>
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="<?= esc(old('email', null, false), 'attr') ?>" required>
        <label for="password">Password (min. 8 karakter)</label>
        <input id="password" type="password" name="password" required>
        <label for="password_confirm">Ulangi password</label>
        <input id="password_confirm" type="password" name="password_confirm" required>
        <div class="aksi-form">
            <button type="submit" class="btn">Daftar</button>
            <button type="submit" name="aksi" value="batal" formnovalidate class="btn btn-sekunder">Batal</button>
        </div>
    </form>
    <p>Sudah punya akun? <a href="<?= base_url('login') ?>">Masuk</a></p>
</div>
<?= $this->endSection() ?>
