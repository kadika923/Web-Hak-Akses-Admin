<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Pengguna extends BaseController
{
    public function index()
    {
        return view('admin/pengguna', ['users' => (new UserModel())->findAll()]);
    }

    public function ubahRole(int $id)
    {
        $role = $this->request->getPost('role');

        // Whitelist: hanya nilai yang kita kenal yang boleh masuk
        if (! in_array($role, ['admin', 'user'], true)) {
            return redirect()->back()->with('error', 'Role tidak valid.');
        }
        // Cegah admin menurunkan dirinya sendiri (akan terkunci dari panel admin)
        if ($id === (int) session()->get('user_id')) {
            return redirect()->back()->with('error', 'Anda tidak bisa mengubah role akun sendiri.');
        }

        (new UserModel())->update($id, ['role' => $role]);

        return redirect()->back()->with('success', 'Role diperbarui.');
    }
}