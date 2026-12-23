<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\ProdukModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * CRUD produk milik user yang sedang login.
 * Admin\Produk mewarisi kelas ini dan hanya mengganti $basePath & $modeAdmin.
 */
class ProdukSaya extends BaseController
{
    protected string $basePath  = 'saya/produk';
    protected bool   $modeAdmin = false;

    /** Cari produk; user biasa hanya boleh menyentuh miliknya sendiri. */
    protected function ambil(int $id): array
    {
        $p = (new ProdukModel())->find($id);

        if ($p === null || (! $this->modeAdmin && (int) $p['user_id'] !== id_login())) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $p;
    }

    protected function aturanForm(bool $adaFile): array
    {
        $rules = [
            'nama'        => 'required|min_length[3]|max_length[150]',
            'kategori_id' => 'permit_empty|is_natural_no_zero|is_not_unique[kategori.id]',
            'harga'       => 'required|is_natural|less_than_equal_to[2000000000]',
            'stok'        => 'required|is_natural|less_than_equal_to[1000000]',
            'deskripsi'   => 'permit_empty|max_length[2000]',
            'status'      => 'required|in_list[tampil,draft]',
        ];
        if ($adaFile) {
            $rules['gambar'] = 'uploaded[gambar]|max_size[gambar,2048]'; // tipe file diperiksa di galatGambar()
        }
        return $rules;
    }

    /** Simpan file upload (jika ada). Mengembalikan nama file baru atau null. */
    protected function simpanGambar(): ?string
    {
        $file = $this->request->getFile('gambar');
        if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        // Nama dibuat sendiri; ekstensi diambil dari ISI file, bukan dari nama aslinya
        $nama = bin2hex(random_bytes(10)) . '.' . ekstensi_gambar_sah($file->getTempName());
        $file->move(FCPATH . 'uploads/produk', $nama);

        return $nama;
    }

    /** Periksa isi file upload. Mengembalikan pesan galat, atau null bila gambar sah. */
    protected function galatGambar(): ?string
    {
        $file = $this->request->getFile('gambar');
        if ($file === null || ekstensi_gambar_sah($file->getTempName()) === null) {
            return 'File bukan gambar yang valid. Gunakan JPG, PNG, atau WEBP.';
        }
        return null;
    }

    protected function adaFileUpload(): bool
    {
        $file = $this->request->getFile('gambar');
        return $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;
    }

    protected function dataForm(): array
    {
        return [
            'nama'        => trim((string) $this->request->getPost('nama')),
            'kategori_id' => $this->request->getPost('kategori_id') ?: null,
            'harga'       => (int) $this->request->getPost('harga'),
            'stok'        => (int) $this->request->getPost('stok'),
            'deskripsi'   => trim((string) $this->request->getPost('deskripsi')),
            'status'      => $this->request->getPost('status'),
        ];
    }

    // ---------------------------------------------------------------- READ
    public function index()
    {
        $q     = trim((string) $this->request->getGet('q'));
        $model = new ProdukModel();
        $model->denganRelasi()->cari($q, null);

        if (! $this->modeAdmin) {
            $model->where('produk.user_id', id_login());
        }

        $produk = $model->orderBy('produk.id', 'DESC')->paginate(10);

        return view('produk/kelola', [
            'produk'    => $produk,
            'pager'     => $model->pager,
            'q'         => $q,
            'basePath'  => $this->basePath,
            'modeAdmin' => $this->modeAdmin,
        ]);
    }

    // -------------------------------------------------------------- CREATE
    public function tambah()
    {
        return view('produk/form', [
            'p'         => null,
            'kategori'  => (new KategoriModel())->orderBy('nama')->findAll(),
            'basePath'  => $this->basePath,
            'modeAdmin' => $this->modeAdmin,
        ]);
    }

    public function simpan()
    {
        if ($this->request->getPost('aksi') === 'batal') {
            return redirect()->to($this->basePath)->with('info', 'Penambahan produk dibatalkan. Tidak ada data yang disimpan.');
        }

        $adaFile = $this->adaFileUpload();
        if (! $this->validate($this->aturanForm($adaFile))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        if ($adaFile && ($galat = $this->galatGambar())) {
            return redirect()->back()->withInput()->with('errors', ['gambar' => $galat]);
        }

        $data            = $this->dataForm();
        $data['user_id'] = id_login();
        $data['gambar']  = $this->simpanGambar();

        (new ProdukModel())->insert($data);

        return redirect()->to($this->basePath)->with('success', 'Produk "' . $data['nama'] . '" berhasil ditambahkan.');
    }

    // -------------------------------------------------------------- UPDATE
    public function edit(int $id)
    {
        return view('produk/form', [
            'p'         => $this->ambil($id),
            'kategori'  => (new KategoriModel())->orderBy('nama')->findAll(),
            'basePath'  => $this->basePath,
            'modeAdmin' => $this->modeAdmin,
        ]);
    }

    public function update(int $id)
    {
        $p = $this->ambil($id);

        if ($this->request->getPost('aksi') === 'batal') {
            return redirect()->to($this->basePath)->with('info', 'Perubahan produk dibatalkan. Data tetap seperti semula.');
        }

        $adaFile = $this->adaFileUpload();
        if (! $this->validate($this->aturanForm($adaFile))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        if ($adaFile && ($galat = $this->galatGambar())) {
            return redirect()->back()->withInput()->with('errors', ['gambar' => $galat]);
        }

        $data = $this->dataForm();

        // Ganti gambar bila ada upload baru, atau hapus bila dicentang
        if ($adaFile) {
            $data['gambar'] = $this->simpanGambar();
            ProdukModel::hapusFile($p['gambar']);
        } elseif ($this->request->getPost('hapus_gambar') === '1') {
            $data['gambar'] = null;
            ProdukModel::hapusFile($p['gambar']);
        }

        (new ProdukModel())->update($id, $data);

        return redirect()->to($this->basePath)->with('success', 'Produk "' . $data['nama'] . '" berhasil diperbarui.');
    }

    // -------------------------------------------------------------- DELETE
    public function hapus(int $id)
    {
        $p = $this->ambil($id);

        ProdukModel::hapusFile($p['gambar']);
        (new ProdukModel())->delete($id);

        return redirect()->to($this->basePath)->with('success', 'Produk "' . $p['nama'] . '" telah dihapus.');
    }
}
