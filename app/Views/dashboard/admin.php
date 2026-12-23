<?= $this->extend('layouts/panel') ?>
<?= $this->section('judul') ?>Dashboard Admin<?= $this->endSection() ?>
<?= $this->section('heading') ?>Dashboard Admin<?= $this->endSection() ?>
<?= $this->section('sub') ?>Selamat datang, <?= esc(session()->get('nama')) ?><?= adalah_super() ? ' (Admin Kampus)' : '' ?><?= $this->endSection() ?>
<?= $this->section('isi') ?>
<div class="kartu-stat">
    <div class="stat"><b><?= (int) $totalUser ?></b><span>Pengguna (<?= (int) $totalAdmin ?> admin)</span></div>
    <div class="stat"><b><?= (int) $totalProduk ?></b><span>Produk (<?= (int) $totalDraft ?> draft)</span></div>
    <div class="stat"><b><?= (int) $totalKategori ?></b><span>Kategori</span></div>
</div>

<div class="dua-kolom">
    <div class="panel-box">
        <h2>Pengguna terbaru</h2>
        <table>
            <?php foreach ($userBaru as $u): ?>
            <tr>
                <td><?= esc($u['nama']) ?><br><span class="muted"><?= esc($u['email']) ?></span></td>
                <td>
                    <?php if ((int) $u['is_super'] === 1): ?><span class="lencana super">Admin Kampus</span>
                    <?php else: ?><span class="lencana <?= esc($u['role'], 'attr') ?>"><?= esc($u['role']) ?></span><?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p><a href="<?= base_url('admin/pengguna') ?>">Kelola pengguna →</a></p>
    </div>
    <div class="panel-box">
        <h2>Produk terbaru</h2>
        <table>
            <?php foreach ($produkBaru as $p): ?>
            <tr>
                <td><?= esc($p['nama']) ?><br><span class="muted">oleh <?= esc($p['pemilik'] ?? '-') ?></span></td>
                <td><span class="lencana <?= esc($p['status'], 'attr') ?>"><?= esc($p['status']) ?></span></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p><a href="<?= base_url('admin/produk') ?>">Kelola produk →</a></p>
    </div>
</div>
<div class="panel-box" style="margin-top:18px">
    <h2>Pintasan admin</h2>
    <a class="btn btn-sekunder" href="<?= base_url('admin/pengguna/tambah') ?>">+ Pengguna</a>
    <a class="btn btn-sekunder" href="<?= base_url('admin/produk/tambah') ?>">+ Produk</a>
    <a class="btn btn-sekunder" href="<?= base_url('admin/kategori/tambah') ?>">+ Kategori</a>
    <a class="btn btn-sekunder" href="<?= base_url('admin/galeri/tambah') ?>">+ Foto Galeri</a>
    <?php if (adalah_super()): ?>
        <a class="btn btn-sekunder" href="<?= base_url('admin/pengaturan') ?>">Pengaturan website</a>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
