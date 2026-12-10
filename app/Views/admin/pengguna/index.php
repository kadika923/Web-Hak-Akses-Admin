<?= $this->extend('layouts/panel') ?>
<?= $this->section('judul') ?>Kelola Pengguna<?= $this->endSection() ?>
<?= $this->section('heading') ?>Kelola Pengguna<?= $this->endSection() ?>
<?= $this->section('sub') ?>Tambah, ubah, dan hapus akun<?= $this->endSection() ?>
<?= $this->section('aksi') ?><a class="btn" href="<?= base_url('admin/pengguna/tambah') ?>">+ Tambah Pengguna</a><?= $this->endSection() ?>
<?= $this->section('isi') ?>
<?php if (! adalah_super()): ?>
    <div class="info-kunci">Anda login sebagai admin biasa. Anda dapat mengelola akun <strong>user</strong>. Akun admin lain hanya dapat diubah oleh <strong>Admin Kampus</strong>.</div>
<?php endif; ?>

<form class="filter" method="get" action="<?= base_url('admin/pengguna') ?>">
    <input type="search" name="q" value="<?= esc($q, 'attr') ?>" placeholder="Cari nama atau email...">
    <button class="btn" type="submit">Cari</button>
    <?php if ($q !== ''): ?><a class="btn btn-sekunder" href="<?= base_url('admin/pengguna') ?>">Reset</a><?php endif; ?>
</form>

<div class="tabel-wrap">
<table>
    <tr><th>Nama</th><th>Email</th><th>Role</th><th>Bergabung</th><th>Aksi</th></tr>
    <?php if ($users === []): ?><tr><td colspan="5" class="kosong">Tidak ada pengguna.</td></tr><?php endif; ?>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= esc($u['nama']) ?><?= (int) $u['id'] === id_login() ? ' <span class="muted">(Anda)</span>' : '' ?></td>
        <td><?= esc($u['email']) ?></td>
        <td>
            <?php if ((int) $u['is_super'] === 1): ?>
                <span class="lencana super">🔒 Admin Kampus</span>
            <?php else: ?>
                <span class="lencana <?= esc($u['role'], 'attr') ?>"><?= esc($u['role']) ?></span>
            <?php endif; ?>
        </td>
        <td><?= esc(date('d M Y', strtotime($u['created_at']))) ?></td>
        <td class="aksi">
            <?php if ((int) $u['id'] === id_login()): ?>
                <a class="btn btn-sekunder btn-kecil" href="<?= base_url('profil/edit') ?>">Edit di Profil</a>
            <?php elseif ((int) $u['is_super'] === 1): ?>
                <span class="muted">Dilindungi</span>
            <?php elseif (boleh_ubah_user($u)): ?>
                <a class="btn btn-sekunder btn-kecil" href="<?= base_url('admin/pengguna/' . $u['id'] . '/edit') ?>">Edit</a>
                <form action="<?= base_url('admin/pengguna/' . $u['id'] . '/hapus') ?>" method="post"
                      data-konfirmasi="Hapus pengguna &quot;<?= esc($u['nama'], 'attr') ?>&quot; beserta semua produknya?">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-bahaya btn-kecil">Hapus</button>
                </form>
            <?php else: ?>
                <span class="muted">Hanya Admin Kampus</span>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
<?= $pager->links() ?>
<?= $this->endSection() ?>
