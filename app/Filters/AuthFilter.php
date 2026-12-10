<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $id = session()->get('user_id');

        if (! session()->get('logged_in') || ! $id) {
            // Simpan halaman tujuan agar setelah login kembali ke sana
            session()->set('url_tujuan', current_url());

            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil data TERBARU dari database di setiap request. Dengan begitu:
        //  - akun yang sudah dihapus langsung terlempar keluar,
        //  - admin yang diturunkan jadi user langsung kehilangan akses admin.
        $user = (new UserModel())->find($id);

        if ($user === null) {
            // remove() (bukan destroy()) supaya flash pesan di bawah tetap terkirim
            session()->remove(['logged_in', 'user_id', 'nama', 'role', 'is_super']);

            return redirect()->to('/login')->with('error', 'Akun Anda sudah tidak ada. Silakan login kembali.');
        }

        session()->set([
            'nama'     => $user['nama'],
            'role'     => $user['role'],
            'is_super' => (int) $user['is_super'] === 1,
        ]);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak ada
    }
}
