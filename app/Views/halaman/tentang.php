<?= $this->extend('layouts/main') ?>
<?= $this->section('judul') ?>Tentang Kami<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<h1><?= esc(pengaturan('tentang_judul', 'Tentang Kami')) ?></h1>
<p class="muted"><?= esc(pengaturan('nama_situs')) ?> · <?= esc(pengaturan('tagline')) ?></p>

<div class="dua-kolom" style="margin-top:16px">
    <div class="panel-box">
        <h2>Siapa kami</h2>
        <?php foreach (preg_split('/\R{2,}/', trim(pengaturan('tentang_isi'))) as $para): ?>
            <?php if (trim($para) !== ''): ?><p><?= nl2br(esc(trim($para))) ?></p><?php endif; ?>
        <?php endforeach; ?>
    </div>
    <div>
        <div class="panel-box">
            <h2>Visi</h2>
            <p><?= nl2br(esc(pengaturan('visi'))) ?></p>
        </div>
        <div class="panel-box" style="margin-top:18px">
            <h2>Misi</h2>
            <ul style="margin:0;padding-left:20px">
                <?php foreach (preg_split('/\R/', trim(pengaturan('misi'))) as $butir): ?>
                    <?php if (trim($butir) !== ''): ?><li><?= esc(trim($butir)) ?></li><?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>

<div class="panel-box" style="margin-top:18px">
    <h2>Hubungi kami</h2>
    <dl class="data">
        <dt>Email</dt><dd><?= esc(pengaturan('email_kontak', '-')) ?></dd>
        <dt>Telepon</dt><dd><?= esc(pengaturan('telepon', '-')) ?></dd>
        <dt>Alamat</dt><dd><?= esc(pengaturan('alamat', '-')) ?></dd>
    </dl>
</div>
<?= $this->endSection() ?>
