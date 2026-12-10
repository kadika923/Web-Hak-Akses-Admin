<?= $this->extend('layouts/panel') ?>
<?= $this->section('judul') ?>Profil Saya<?= $this->endSection() ?>
<?= $this->section('heading') ?>Profil Saya<?= $this->endSection() ?>
<?= $this->section('sub') ?>Data akun Anda<?= $this->endSection() ?>
<?= $this->section('aksi') ?><a class="btn" href="<?= base_url('profil/edit') ?>">Edit Profil</a><?= $this->endSection() ?>
<?= $this->section('isi') ?>
<div class="panel-box" style="max-width:640px">
    <div class="profil-kepala">
        <span class="avatar"><?= esc(inisial($u['nama'])) ?></span>
        <div>
            <h2 style="margin:0"><?= esc($u['nama']) ?></h2>
            <?php if ((int) $u['is_super'] === 1): ?><span class="lencana super">Admin Kampus</span>
            <?php else: ?><span class="lencana <?= esc($u['role'], 'attr') ?>"><?= esc($u['role']) ?></span><?php endif; ?>
        </div>
    </div>
    <dl class="data">
        <dt>Email</dt><dd><?= esc($u['email']) ?></dd>
        <dt>No. HP</dt><dd><?= $u['no_hp'] ? esc($u['no_hp']) : '<span class="muted">-</span>' ?></dd>
        <dt>Bio</dt><dd><?= $u['bio'] ? nl2br(esc($u['bio'])) : '<span class="muted">-</span>' ?></dd>
        <dt>Produk saya</dt><dd><?= (int) $jumlahProduk ?></dd>
        <dt>Bergabung</dt><dd><?= esc(date('d M Y', strtotime($u['created_at']))) ?></dd>
    </dl>
</div>

<?php if ((int) $u['is_super'] === 1): ?>
    <div class="info-kunci" style="max-width:640px;margin-top:16px">🔒 Anda adalah <strong>Admin Kampus</strong> (admin utama). Akun ini bersifat paten: role tidak bisa diubah dan akun tidak bisa dihapus oleh siapa pun, termasuk admin lain.</div>
<?php elseif ($u['role'] === 'user'): ?>
    <div class="zona-bahaya" style="max-width:640px">
        <h2>Hapus akun</h2>
        <p class="muted">Seluruh produk milik Anda ikut terhapus dan tindakan ini tidak dapat dibatalkan.</p>
        <form action="<?= base_url('profil/hapus') ?>" method="post" data-konfirmasi="Hapus akun beserta semua produk Anda secara permanen?">
            <?= csrf_field() ?>
            <label for="pw-hapus">Masukkan password untuk konfirmasi</label>
            <input id="pw-hapus" type="password" name="password" required style="max-width:280px">
            <div class="aksi-form"><button type="submit" class="btn btn-bahaya">Hapus Akun Saya</button></div>
        </form>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
