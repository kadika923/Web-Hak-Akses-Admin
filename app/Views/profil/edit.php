<?= $this->extend('layouts/panel') ?>
<?= $this->section('judul') ?>Edit Profil<?= $this->endSection() ?>
<?= $this->section('heading') ?>Edit Profil<?= $this->endSection() ?>
<?= $this->section('sub') ?>Perbarui data diri Anda<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<form action="<?= base_url('profil/update') ?>" method="post" class="panel-box" style="max-width:640px">
    <?= csrf_field() ?>
    <label for="nama">Nama lengkap</label>
    <input id="nama" name="nama" value="<?= esc(old('nama', $u['nama'], false), 'attr') ?>" required>

    <div class="baris2">
        <div><label for="email">Email</label>
            <input id="email" type="email" name="email" value="<?= esc(old('email', $u['email'], false), 'attr') ?>" required></div>
        <div><label for="no_hp">No. HP</label>
            <input id="no_hp" name="no_hp" value="<?= esc(old('no_hp', $u['no_hp'] ?? '', false), 'attr') ?>" placeholder="08xxxxxxxxxx"></div>
    </div>

    <label for="bio">Bio singkat</label>
    <textarea id="bio" name="bio" maxlength="500"><?= esc(old('bio', $u['bio'] ?? '', false)) ?></textarea>

    <h2 style="margin-top:22px">Ganti password <span class="muted">(opsional)</span></h2>
    <label for="password_lama">Password lama</label>
    <input id="password_lama" type="password" name="password_lama" autocomplete="current-password">
    <div class="baris2">
        <div><label for="password_baru">Password baru</label>
            <input id="password_baru" type="password" name="password_baru" autocomplete="new-password"></div>
        <div><label for="password_confirm">Ulangi password baru</label>
            <input id="password_confirm" type="password" name="password_confirm" autocomplete="new-password"></div>
    </div>
    <div class="bantu">Kosongkan bagian ini bila tidak ingin mengganti password.</div>

    <div class="aksi-form">
        <button type="submit" class="btn">Simpan Perubahan</button>
        <button type="submit" name="aksi" value="batal" formnovalidate class="btn btn-sekunder">Batal</button>
    </div>
</form>
<?= $this->endSection() ?>
