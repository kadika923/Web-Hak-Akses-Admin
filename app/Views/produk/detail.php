<?= $this->extend('layouts/main') ?>
<?= $this->section('judul') ?><?= esc($p['nama']) ?><?= $this->endSection() ?>
<?= $this->section('isi') ?>
<p><a href="<?= base_url('produk') ?>">← Kembali ke katalog</a></p>
<div class="detail">
    <div class="gbr">
        <?php if ($p['gambar']): ?>
            <img src="<?= esc(url_gambar($p['gambar']), 'attr') ?>" alt="<?= esc($p['nama'], 'attr') ?>">
        <?php else: ?><?= esc(inisial($p['nama'])) ?><?php endif; ?>
    </div>
    <div>
        <h1><?= esc($p['nama']) ?></h1>
        <p class="muted"><?= esc($p['kategori_nama'] ?? 'Tanpa kategori') ?> · dijual oleh <?= esc($p['pemilik'] ?? '-') ?></p>
        <p style="font-size:1.6rem;font-weight:700;color:var(--teal-d);margin:8px 0"><?= rupiah($p['harga']) ?></p>
        <p>Stok: <strong><?= (int) $p['stok'] ?></strong>
            <?php if ($p['status'] !== 'tampil'): ?><span class="lencana draft">Draft (tidak tampil publik)</span><?php endif; ?></p>
        <div class="panel-box"><?= $p['deskripsi'] ? nl2br(esc($p['deskripsi'])) : '<span class="muted">Belum ada deskripsi.</span>' ?></div>

        <?php $wa = nomor_wa($p['pemilik_hp'] ?? null); ?>
        <?php if ($p['status'] === 'tampil'): ?>
            <?php if ($wa): ?>
                <p><a class="btn" target="_blank" rel="noopener"
                      href="https://wa.me/<?= $wa ?>?text=<?= rawurlencode('Halo, saya tertarik dengan ' . $p['nama'] . ' di ' . pengaturan('nama_situs')) ?>">Pesan via WhatsApp</a></p>
            <?php else: ?>
                <p class="muted">Penjual belum mencantumkan nomor kontak.</p>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($pemilik): ?>
            <p><a class="btn" href="<?= base_url('saya/produk/' . $p['id'] . '/edit') ?>">Edit produk ini</a></p>
        <?php elseif (adalah_admin()): ?>
            <p><a class="btn" href="<?= base_url('admin/produk/' . $p['id'] . '/edit') ?>">Edit (admin)</a></p>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
