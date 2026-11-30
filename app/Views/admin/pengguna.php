<?= $this->extend('layouts/main') ?>
<?= $this->section('judul') ?>Kelola Pengguna<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<h1>Kelola Pengguna</h1>
<table>
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th><th>Ubah Role</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= $u['id'] ?></td>
        <td><?= esc($u['nama']) ?></td>
        <td><?= esc($u['email']) ?></td>
        <td><span class="badge"><?= esc($u['role']) ?></span></td>
        <td>
            <form action="/admin/pengguna/<?= $u['id'] ?>/role" method="post" style="display:flex;gap:6px">
                <?= csrf_field() ?>
                <select name="role" style="width:auto;margin:0">
                    <option value="user"  <?= $u['role'] === 'user'  ? 'selected' : '' ?>>user</option>
                    <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                </select>
                <button type="submit" style="margin:0;padding:2px 8px">Simpan</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?= $this->endSection() ?>