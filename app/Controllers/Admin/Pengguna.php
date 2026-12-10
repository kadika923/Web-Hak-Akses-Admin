<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProdukModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * CRUD pengguna oleh admin.
 *
 * ATURAN ADMIN KAMPUS (paten) — dijaga di 4 lapis:
 *   1. Tampilan : tombol Edit/Hapus/Ubah role disembunyikan
 *   2. Controller: semua aksi di bawah memeriksa boleh_ubah_user()/boleh_ubah_role()
 *   3. Model     : UserModel menolak penurunan role & penghapusan akun is_super
 *   4. Database  : is_super tidak ada di allowedFields, jadi tidak bisa diisi dari form
 */
class Pengguna extends BaseController
{
    protected function ambil(int $id): array
    {
        $u = (new UserModel())->find($id);
        if ($u === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $u;
    }

    /** Tolak bila admin yang login tidak berhak atas akun $u. Mengembalikan redirect atau null. */
    protected function tolak(array $u)
    {
        if ((int) $u['id'] === id_login()) {
            return redirect()->to('/profil/edit')->with('info', 'Akun Anda sendiri diubah lewat halaman Profil.');
        }
        if ((int) $u['is_super'] === 1) {
            return redirect()->to('/admin/pengguna')
                ->with('error', 'Admin Kampus adalah akun utama dan tidak dapat diubah atau dihapus.');
        }
        if (! boleh_ubah_user($u)) {
            return redirect()->to('/admin/pengguna')
                ->with('error', 'Hanya Admin Kampus yang boleh mengubah atau menghapus akun admin lain.');
        }
        return null;
    }

    // ---------------------------------------------------------------- READ
    public function index()
    {
        $q     = trim((string) $this->request->getGet('q'));
        $model = new UserModel();

        if ($q !== '') {
            $model->groupStart()->like('nama', $q)->orLike('email', $q)->groupEnd();
        }

        return view('admin/pengguna/index', [
            'users' => $model->orderBy('is_super', 'DESC')->orderBy('role')->orderBy('id')->paginate(10),
            'pager' => $model->pager,
            'q'     => $q,
        ]);
    }

    // -------------------------------------------------------------- CREATE
    public function tambah()
    {
        return view('admin/pengguna/form', ['u' => null]);
    }

    public function simpan()
    {
        if ($this->request->getPost('aksi') === 'batal') {
            return redirect()->to('/admin/pengguna')->with('info', 'Penambahan pengguna dibatalkan.');
        }

        $rules = [
            'nama'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|max_length[120]|is_unique[users.email]',
            'password'         => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Hanya Admin Kampus yang boleh membuat akun admin; selain itu dipaksa 'user'
        $role = 'user';
        if (adalah_super() && $this->request->getPost('role') === 'admin') {
            $role = 'admin';
        }

        (new UserModel())->insert([
            'nama'     => trim((string) $this->request->getPost('nama')),
            'email'    => trim((string) $this->request->getPost('email')),
            'password' => $this->request->getPost('password'),
            'role'     => $role,
        ]);

        return redirect()->to('/admin/pengguna')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    // -------------------------------------------------------------- UPDATE
    public function edit(int $id)
    {
        $u = $this->ambil($id);
        if ($r = $this->tolak($u)) {
            return $r;
        }
        return view('admin/pengguna/form', ['u' => $u]);
    }

    public function update(int $id)
    {
        $u = $this->ambil($id);
        if ($r = $this->tolak($u)) {
            return $r;
        }

        if ($this->request->getPost('aksi') === 'batal') {
            return redirect()->to('/admin/pengguna')->with('info', 'Perubahan data pengguna dibatalkan.');
        }

        $rules = [
            'nama'             => 'required|min_length[3]|max_length[100]',
            'email'            => "required|valid_email|max_length[120]|is_unique[users.email,id,{$id}]",
            'password'         => 'permit_empty|min_length[8]',
            'password_confirm' => 'matches[password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama'  => trim((string) $this->request->getPost('nama')),
            'email' => trim((string) $this->request->getPost('email')),
        ];
        if ((string) $this->request->getPost('password') !== '') {
            $data['password'] = $this->request->getPost('password');
        }

        // Role hanya diterima dari Admin Kampus, dan hanya nilai yang dikenal
        $pesanRole = '';
        if (boleh_ubah_role($u)) {
            $roleBaru = $this->request->getPost('role');
            if (in_array($roleBaru, ['admin', 'user'], true)) {
                $data['role'] = $roleBaru;
                if ($roleBaru !== $u['role']) {
                    $pesanRole = ' Role diubah menjadi ' . $roleBaru . '.';
                }
            }
        }

        (new UserModel())->update($id, $data);

        return redirect()->to('/admin/pengguna')->with('success', 'Data "' . $data['nama'] . '" berhasil diperbarui.' . $pesanRole);
    }

    // -------------------------------------------------------------- DELETE
    public function hapus(int $id)
    {
        $u = $this->ambil($id);
        if ($r = $this->tolak($u)) {
            return $r;
        }

        foreach ((new ProdukModel())->where('user_id', $id)->findAll() as $p) {
            ProdukModel::hapusFile($p['gambar']);
        }
        (new UserModel())->delete($id);

        return redirect()->to('/admin/pengguna')->with('success', 'Pengguna "' . $u['nama'] . '" beserta produknya telah dihapus.');
    }
}
