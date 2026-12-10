<?php
$sukses = session()->getFlashdata('success');
$galat  = session()->getFlashdata('error');
$info   = session()->getFlashdata('info');
$daftar = session()->getFlashdata('errors');
?>
<div class="toast-wrap" aria-live="polite">
    <?php if ($sukses): ?>
        <div class="toast success"><span class="ikon">✓</span><div><?= esc($sukses) ?></div><button type="button" class="tutup" aria-label="Tutup">×</button></div>
    <?php endif; ?>
    <?php if ($galat): ?>
        <div class="toast error"><span class="ikon">!</span><div><?= esc($galat) ?></div><button type="button" class="tutup" aria-label="Tutup">×</button></div>
    <?php endif; ?>
    <?php if ($info): ?>
        <div class="toast info"><span class="ikon">i</span><div><?= esc($info) ?></div><button type="button" class="tutup" aria-label="Tutup">×</button></div>
    <?php endif; ?>
    <?php if ($daftar): ?>
        <div class="toast error"><span class="ikon">!</span><div>Periksa kembali isian Anda:<ul>
            <?php foreach ((array) $daftar as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?>
        </ul></div><button type="button" class="tutup" aria-label="Tutup">×</button></div>
    <?php endif; ?>
</div>
<dialog id="dlg-konfirmasi">
    <h2>Konfirmasi</h2>
    <p data-teks></p>
    <div class="aksi-form">
        <button type="button" class="btn btn-sekunder" data-tidak>Batal</button>
        <button type="button" class="btn btn-bahaya" data-ya>Ya, lanjutkan</button>
    </div>
</dialog>
