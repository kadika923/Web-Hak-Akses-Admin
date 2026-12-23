<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GaleriModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** CRUD foto galeri (khusus admin). */
class Galeri extends BaseController
{
    protected function ambil(int $id): array
    {
        $g = (new GaleriModel())->find($id);
        if ($g === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $g;
    }

    protected function adaFile(): bool
    {
        $file = $this->request->getFile('gambar');
        return $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;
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

    protected function simpanFile(): string
    {
        $file = $this->request->getFile('gambar');
        // Nama dibuat sendiri; ekstensi diambil dari ISI file, bukan dari nama aslinya
        $nama = bin2hex(random_bytes(10)) . '.' . ekstensi_gambar_sah($file->getTempName());
        $file->move(FCPATH . 'uploads/galeri', $nama);
        return $nama;
    }

    protected function aturan(bool $wajibFile): array
    {
        $rules = [
            'judul'      => 'required|min_length[3]|max_length[100]',
            'keterangan' => 'permit_empty|max_length[255]',
        ];
        if ($wajibFile || $this->adaFile()) {
            $rules['gambar'] = 'uploaded[gambar]|max_size[gambar,2048]'; // tipe file diperiksa di galatGambar()
        }
        return $rules;
    }

    // ---------------------------------------------------------------- READ
    public function index()
    {
        $model = new GaleriModel();

        return view('admin/galeri/index', [
            'foto'  => $model->orderBy('id', 'DESC')->paginate(12),
            'pager' => $model->pager,
        ]);
    }

    // -------------------------------------------------------------- CREATE
    public function tambah()
    {
        return view('admin/galeri/form', ['g' => null]);
    }

    public function simpan()
    {
        if ($this->request->getPost('aksi') === 'batal') {
            return redirect()->to('/admin/galeri')->with('info', 'Penambahan foto dibatalkan.');
        }
        if (! $this->validate($this->aturan(true))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        if ($galat = $this->galatGambar()) {
            return redirect()->back()->withInput()->with('errors', ['gambar' => $galat]);
        }

        $judul = trim((string) $this->request->getPost('judul'));
        (new GaleriModel())->insert([
            'judul'      => $judul,
            'keterangan' => trim((string) $this->request->getPost('keterangan')) ?: null,
            'gambar'     => $this->simpanFile(),
        ]);

        return redirect()->to('/admin/galeri')->with('success', 'Foto "' . $judul . '" berhasil ditambahkan ke galeri.');
    }

    // -------------------------------------------------------------- UPDATE
    public function edit(int $id)
    {
        return view('admin/galeri/form', ['g' => $this->ambil($id)]);
    }

    public function update(int $id)
    {
        $g = $this->ambil($id);

        if ($this->request->getPost('aksi') === 'batal') {
            return redirect()->to('/admin/galeri')->with('info', 'Perubahan foto dibatalkan.');
        }
        if (! $this->validate($this->aturan(false))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        if ($this->adaFile() && ($galat = $this->galatGambar())) {
            return redirect()->back()->withInput()->with('errors', ['gambar' => $galat]);
        }

        $judul = trim((string) $this->request->getPost('judul'));
        $data  = [
            'judul'      => $judul,
            'keterangan' => trim((string) $this->request->getPost('keterangan')) ?: null,
        ];
        if ($this->adaFile()) {
            $data['gambar'] = $this->simpanFile();
            GaleriModel::hapusFile($g['gambar']);
        }
        (new GaleriModel())->update($id, $data);

        return redirect()->to('/admin/galeri')->with('success', 'Foto "' . $judul . '" berhasil diperbarui.');
    }

    // -------------------------------------------------------------- DELETE
    public function hapus(int $id)
    {
        $g = $this->ambil($id);
        GaleriModel::hapusFile($g['gambar']);
        (new GaleriModel())->delete($id);

        return redirect()->to('/admin/galeri')->with('success', 'Foto "' . $g['judul'] . '" telah dihapus.');
    }
}
