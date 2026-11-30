<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $this->renderSection('judul') ?> - Katalog Produk</title>
<style>
  body{font-family:system-ui,sans-serif;margin:0;background:#f4f5fb;color:#16213a}
  nav{background:#16213a;color:#fff;padding:12px 24px;display:flex;gap:16px;align-items:center}
  nav a{color:#fff;text-decoration:none}
  nav .kanan{margin-left:auto}
  main{max-width:720px;margin:24px auto;padding:0 16px}
  .kotak{background:#fff;padding:16px;border-radius:8px;max-width:320px;box-shadow:0 1px 3px #0002}
  label{display:block;font-weight:600;margin-top:10px}
  input,select{width:100%;padding:8px;box-sizing:border-box;margin-top:4px}
  button{background:#0f9aa8;color:#fff;border:0;padding:8px 14px;border-radius:4px;cursor:pointer;margin-top:12px}
  nav button{background:#d9444f;margin:0;padding:4px 10px}
  .sukses{background:#d9f2e2;color:#1b6b3a;padding:10px;border-radius:4px;margin-bottom:12px}
  .galat{background:#fbdde0;color:#8a1c28;padding:10px;border-radius:4px;margin-bottom:12px}
  table{width:100%;border-collapse:collapse;background:#fff}
  th{background:#16213a;color:#fff;text-align:left}
  th,td{padding:8px;border-bottom:1px solid #e3e5ee}
  .badge{background:#5b4fa3;color:#fff;border-radius:10px;padding:2px 8px;font-size:12px}
</style>
</head>
<body>
<nav>
    <strong>Katalog Produk</strong>
    <?php if (session()->get('logged_in')): ?>
        <a href="/dashboard">Dashboard</a>
        <a href="/produk">Produk</a>
        <?php if (session()->get('role') === 'admin'): ?>
            <a href="/admin/pengguna">Kelola Pengguna</a>
        <?php endif; ?>
        <span class="kanan">
            <?= esc(session()->get('nama')) ?> (<?= esc(session()->get('role')) ?>)
            <form action="/logout" method="post" style="display:inline">
                <?= csrf_field() ?>
                <button type="submit">Logout</button>
            </form>
        </span>
    <?php endif; ?>
</nav>
<main>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="sukses"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="galat"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="galat"><ul>
            <?php foreach (session()->getFlashdata('errors') as $e): ?>
                <li><?= esc($e) ?></li>
            <?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <?= $this->renderSection('isi') ?>
</main>
</body>
</html>