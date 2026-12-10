<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use App\Models\UserModel;

/** CRUD profil milik user yang sedang login (Create = register). */
class Profil extends BaseController
{
    protected function saya(): array
    {
        return (new UserModel())->find(id_login());
    }

    // ---------------------------------------------------------------- READ
    public function index()
    {
        return view('profil/index', [
            'u'          => $this->saya(),
            'jumlahProduk' => (new ProdukModel())->where('user_id', id_login())->countAllResults(),
        ]);
    }

    // -------------------------------------------------------------- UPDATE
    public function edit()
    {
        return view('profil/edit', ['u' => $this->saya()]);
    }

    public function update()
    {
        if ($this->request->getPost('aksi') === 'batal') {
            return redirect()->to('/profil')->with('info', 'Perubahan profil dibatalkan.');
        }

        $u  = $this->saya();
        $id = (int) $u['id'];

        $rules = [
            'nama'             => 'required|min_length[3]|max_length[100]',
            'email'            => "required|valid_email|max_length[120]|is_unique[users.email,id,{$id}]",
            'no_hp'            => 'permit_empty|max_length[20]|regex_match[/^[0-9+\-\s]+$/]',
            'bio'              => 'permit_empty|max_length[500]',
            'password_baru'    => 'permit_empty|min_length[8]',
            'password_confirm' => 'matches[password_baru]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama'  => trim((string) $this->request->getPost('nama')),
            'email' => trim((string) $this->request->getPost('email')),
            'no_hp' => trim((string) $this->request->getPost('no_hp')) ?: null,
            'bio'   => trim((string) $this->request->getPost('bio')) ?: null,
        ];

        // Ganti password hanya bila diisi, dan wajib menyebut password lama
        $passwordBaru = (string) $this->request->getPost('password_baru');
        if ($passwordBaru !== '') {
            if (! password_verify((string) $this->request->getPost('password_lama'), $u['password'])) {
                return redirect()->back()->withInput()->with('error', 'Password lama salah. Password tidak diubah.');
            }
            $data['password'] = $passwordBaru;
        }

        // 'role' tidak pernah diambil dari form profil
        (new UserModel())->update($id, $data);
        session()->set('nama', $data['nama']);

        return redirect()->to('/profil')->with('success', 'Profil berhasil diperbarui.');
    }

    // -------------------------------------------------------------- DELETE
    public function hapus()
    {
        $u = $this->saya();

        // Admin (apalagi Admin Kampus) tidak menghapus akunnya lewat sini
        if ($u['role'] !== 'user') {
            return redirect()->to('/profil')->with('error', 'Akun admin tidak dapat dihapus sendiri. Hubungi Admin Kampus.');
        }
        if (! password_verify((string) $this->request->getPost('password'), $u['password'])) {
            return redirect()->to('/profil')->with('error', 'Password salah. Akun tidak dihapus.');
        }

        // Bersihkan file gambar produk milik user (baris produk ikut terhapus via foreign key)
        foreach ((new ProdukModel())->where('user_id', $u['id'])->findAll() as $p) {
            ProdukModel::hapusFile($p['gambar']);
        }
        (new UserModel())->delete($u['id']);

        // remove() (bukan destroy()) agar pesan di bawah tetap tampil
        session()->remove(['logged_in', 'user_id', 'nama', 'role', 'is_super']);
        session()->regenerate();

        return redirect()->to('/')->with('success', 'Akun Anda telah dihapus. Terima kasih sudah bergabung.');
    }
}
