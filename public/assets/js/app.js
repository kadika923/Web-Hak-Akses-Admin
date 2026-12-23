(function () {
  // ---- Notifikasi (toast): tutup otomatis setelah 6 detik ----
  function tutupToast(t) { t.classList.add('keluar'); setTimeout(function () { t.remove(); }, 300); }
  function pasangToast(t) {
    var x = t.querySelector('.tutup');
    if (x) x.addEventListener('click', function () { tutupToast(t); });
    setTimeout(function () { tutupToast(t); }, 6000);
  }
  document.querySelectorAll('.toast').forEach(pasangToast);

  // Notifikasi dari JavaScript (mis. "penghapusan dibatalkan")
  window.tampilNotif = function (tipe, pesan) {
    var wrap = document.querySelector('.toast-wrap');
    if (!wrap) { wrap = document.createElement('div'); wrap.className = 'toast-wrap'; document.body.appendChild(wrap); }
    var t = document.createElement('div');
    t.className = 'toast ' + tipe;
    var ikon = document.createElement('span'); ikon.className = 'ikon'; ikon.textContent = tipe === 'success' ? '✓' : (tipe === 'error' ? '!' : 'i');
    var isi = document.createElement('div'); isi.textContent = pesan;
    var x = document.createElement('button'); x.type = 'button'; x.className = 'tutup'; x.textContent = '×';
    t.appendChild(ikon); t.appendChild(isi); t.appendChild(x);
    wrap.appendChild(t); pasangToast(t);
  };

  // ---- Dialog konfirmasi untuk form dengan data-konfirmasi="..." ----
  var dlg = document.getElementById('dlg-konfirmasi');
  var formTertunda = null;
  if (dlg && typeof dlg.showModal === 'function') {
    document.addEventListener('submit', function (e) {
      var f = e.target;
      var teks = f.getAttribute && f.getAttribute('data-konfirmasi');
      if (!teks) return;
      e.preventDefault();
      formTertunda = f;
      dlg.querySelector('[data-teks]').textContent = teks;
      dlg.showModal();
    });
    dlg.querySelector('[data-ya]').addEventListener('click', function () {
      var f = formTertunda; dlg.close(); formTertunda = null;
      if (f) { f.removeAttribute('data-konfirmasi'); f.submit(); }
    });
    dlg.querySelector('[data-tidak]').addEventListener('click', function () {
      dlg.close(); formTertunda = null; window.tampilNotif('info', 'Aksi dibatalkan. Tidak ada data yang diubah.');
    });
  } else {
    document.addEventListener('submit', function (e) {
      var teks = e.target.getAttribute && e.target.getAttribute('data-konfirmasi');
      if (teks && !window.confirm(teks)) { e.preventDefault(); }
    });
  }

  // ---- Pratinjau gambar sebelum upload ----
  var fileGambar = document.getElementById('gambar');
  var pratinjau = document.getElementById('pratinjau');
  if (fileGambar && pratinjau) {
    fileGambar.addEventListener('change', function () {
      var f = fileGambar.files && fileGambar.files[0];
      if (f) { pratinjau.src = URL.createObjectURL(f); pratinjau.style.display = 'block'; }
    });
  }

  // ---- Lightbox galeri ----
  var df = document.getElementById('dlg-foto');
  if (df && typeof df.showModal === 'function') {
    document.querySelectorAll('.foto').forEach(function (el) {
      el.addEventListener('click', function () {
        document.getElementById('dlg-foto-img').src = el.getAttribute('data-foto');
        document.getElementById('dlg-foto-judul').textContent = el.getAttribute('data-judul');
        document.getElementById('dlg-foto-ket').textContent = el.getAttribute('data-ket') || '';
        df.showModal();
      });
    });
    document.getElementById('dlg-foto-tutup').addEventListener('click', function () { df.close(); });
    df.addEventListener('click', function (e) { if (e.target === df) df.close(); });
  }

  // ---- Menu samping (mobile) ----
  var tm = document.getElementById('tombol-menu'), sisi = document.getElementById('sisi');
  if (tm && sisi) tm.addEventListener('click', function () { sisi.classList.toggle('buka'); });
})();
