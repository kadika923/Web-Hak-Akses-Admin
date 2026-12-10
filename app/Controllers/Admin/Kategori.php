<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** CRUD kategori produk (bagian dari pengelolaan konten website). */
class Kategori extends BaseController
{
    protected function ambil(int $id): array
    {
        $k = (new KategoriModel())->find($id);
        if ($k === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $k;
    }

    public function index()
    {
        return view('admin/kategori/index', [
            'kategori' => (new KategoriModel())->denganJumlah()->orderBy('nama')->findAll(),
        ]);
    }

    public function tambah()
    {
        return view('admin/kategori/form', ['k' => null]);
    }

    public function simpan()
    {
        if ($this->request->getPost('aksi') === 'batal') {
            return redirect()->to('/admin/kategori')->with('info', 'Penambahan kategori dibatalkan.');
        }

        $rules = [
            'nama'      => 'required|min_length[2]|max_length[80]|is_unique[kategori.nama]',
            'deskripsi' => 'permit_empty|max_length[255]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nama = trim((string) $this->request->getPost('nama'));
        (new KategoriModel())->insert([
            'nama'      => $nama,
            'deskripsi' => trim((string) $this->request->getPost('deskripsi')) ?: null,
        ]);

        return redirect()->to('/admin/kategori')->with('success', 'Kategori "' . $nama . '" berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        return view('admin/kategori/form', ['k' => $this->ambil($id)]);
    }

    public function update(int $id)
    {
        $this->ambil($id);

        if ($this->request->getPost('aksi') === 'batal') {
            return redirect()->to('/admin/kategori')->with('info', 'Perubahan kategori dibatalkan.');
        }

        $rules = [
            'nama'      => "required|min_length[2]|max_length[80]|is_unique[kategori.nama,id,{$id}]",
            'deskripsi' => 'permit_empty|max_length[255]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $nama = trim((string) $this->request->getPost('nama'));
        (new KategoriModel())->update($id, [
            'nama'      => $nama,
            'deskripsi' => trim((string) $this->request->getPost('deskripsi')) ?: null,
        ]);

        return redirect()->to('/admin/kategori')->with('success', 'Kategori "' . $nama . '" berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        $k = $this->ambil($id);
        (new KategoriModel())->delete($id);   // produk terkait otomatis jadi "tanpa kategori" (FK SET NULL)

        return redirect()->to('/admin/kategori')->with('success', 'Kategori "' . $k['nama'] . '" telah dihapus.');
    }
}
