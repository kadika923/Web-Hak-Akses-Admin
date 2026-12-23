<?= $this->extend('layouts/main') ?>
<?= $this->section('judul') ?>Galeri<?= $this->endSection() ?>
<?= $this->section('isi') ?>
<h1>Galeri</h1>
<p class="muted">Klik foto untuk memperbesar.</p>

<?php if ($foto === []): ?>
    <div class="panel-box kosong">Galeri masih kosong.</div>
<?php else: ?>
    <div class="grid galeri">
        <?php foreach ($foto as $f): ?>
            <figure class="foto" data-foto="<?= esc(base_url('uploads/galeri/' . rawurlencode($f['gambar'])), 'attr') ?>"
                    data-judul="<?= esc($f['judul'], 'attr') ?>" data-ket="<?= esc($f['keterangan'] ?? '', 'attr') ?>">
                <img src="<?= esc(base_url('uploads/galeri/' . rawurlencode($f['gambar'])), 'attr') ?>" alt="<?= esc($f['judul'], 'attr') ?>" loading="lazy">
                <figcaption><?= esc($f['judul']) ?></figcaption>
            </figure>
        <?php endforeach; ?>
    </div>
    <?= $pager->links() ?>
<?php endif; ?>

<dialog id="dlg-foto" class="dlg-foto">
    <img id="dlg-foto-img" src="" alt="">
    <p><strong id="dlg-foto-judul"></strong><br><span class="muted" id="dlg-foto-ket"></span></p>
    <div class="aksi-form" style="justify-content:flex-end"><button type="button" class="btn btn-sekunder" id="dlg-foto-tutup">Tutup</button></div>
</dialog>
<?= $this->endSection() ?>
