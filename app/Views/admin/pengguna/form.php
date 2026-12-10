<?php $edit = $u !== null; ?>
<?= $this->extend('layouts/panel') ?>
<?= $this->section('judul') ?><?= $edit ? 'Edit Pengguna' : 'Tambah Pengguna' ?><?= $this->endSection() ?>
<?= $this->section('heading') ?><?= $edit ? 'Edit Pengguna' : 'Tambah Pengguna' ?><?= $this->endSection() ?>
<?= $this->section('sub') ?><?= $edit ? esc($u['email']) : 'Buat akun baru' ?><?= $this->endSection() ?>
<?= $this->section('isi') ?>
<form action="<?= $edit ? base_url('admin/pengguna/' . $u['id'] . '/update') : base_url('admin/pengguna/simpan') ?>" method="post" class="panel-box" style="max-width:640px">
    <?= csrf_field() ?>
    <label for="nama">Nama lengkap</label>
    <input id="nama" name="nama" value="<?= esc(old('nama', $edit ? $u['nama'] : '', false), 'attr') ?>" required>

    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="<?= esc(old('email', $edit ? $u['email'] : '', false), 'attr') ?>" required>

    <label for="role">Role</label>
    <?php if (! $edit || boleh_ubah_role($u)): ?>
        <?php if (adalah_super()): ?>
            <?php $roleNow = old('role', $edit ? $u['role'] : 'user', false); ?>
            <select id="role" name="role">
                <option value="user"  <?= $roleNow === 'user'  ? 'selected' : '' ?>>user</option>
                <option value="admin" <?= $roleNow === 'admin' ? 'selected' : '' ?>>admin</option>
            </select>
            <div class="bantu">Hanya Admin Kampus yang dapat mengangkat atau menurunkan admin.</div>
        <?php else: ?>
            <input value="user" disabled>
            <div class="bantu">Admin biasa hanya dapat membuat akun dengan role user.</div>
        <?php endif; ?>
    <?php else: ?>
        <input value="<?= esc($u['role'], 'attr') ?>" disabled>
        <div class="bantu">Role akun ini hanya dapat diubah oleh Admin Kampus.</div>
    <?php endif; ?>

    <label for="password">Password<?= $edit ? ' baru (kosongkan bila tidak diganti)' : ' (min. 8 karakter)' ?></label>
    <input id="password" type="password" name="password" autocomplete="new-password" <?= $edit ? '' : 'required' ?>>
    <label for="password_confirm">Ulangi password</label>
    <input id="password_confirm" type="password" name="password_confirm" autocomplete="new-password" <?= $edit ? '' : 'required' ?>>

    <div class="aksi-form">
        <button type="submit" class="btn"><?= $edit ? 'Simpan Perubahan' : 'Simpan Pengguna' ?></button>
        <button type="submit" name="aksi" value="batal" formnovalidate class="btn btn-sekunder">Batal</button>
    </div>
</form>
<?= $this->endSection() ?>
