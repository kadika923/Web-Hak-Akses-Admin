<div class="kartu">
    <a class="gbr" href="<?= base_url('produk/' . $p['id']) ?>">
        <?php if ($p['gambar']): ?>
            <img src="<?= esc(url_gambar($p['gambar']), 'attr') ?>" alt="<?= esc($p['nama'], 'attr') ?>" loading="lazy">
        <?php else: ?>
            <?= esc(inisial($p['nama'])) ?>
        <?php endif; ?>
    </a>
    <div class="isi">
        <a class="judul" href="<?= base_url('produk/' . $p['id']) ?>"><?= esc($p['nama']) ?></a>
        <span class="muted"><?= esc($p['kategori_nama'] ?? 'Tanpa kategori') ?> · oleh <?= esc($p['pemilik'] ?? '-') ?></span>
        <span class="harga"><?= rupiah($p['harga']) ?></span>
    </div>
</div>
