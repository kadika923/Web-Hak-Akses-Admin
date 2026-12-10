<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function attempt()
    {
        // 1. Batasi percobaan login: maks 5 kali per menit per alamat IP
        $throttler = service('throttler');
        $kunci = 'login-' . md5($this->request->getIPAddress());
        if ($throttler->check($kunci, 5, MINUTE) === false) {
            return redirect()->to('/login')->withInput()
                ->with('error', 'Terlalu banyak percobaan. Coba lagi dalam ' . $throttler->getTokenTime() . ' detik.');
        }

        // 2. Validasi bentuk input
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];
        if (! $this->validate($rules)) {
            return redirect()->to('/login')->withInput()->with('errors', $this->validator->getErrors());
        }

        // 3. Cari user + cocokkan password
        $user = (new UserModel())->where('email', $this->request->getPost('email'))->first();

        if ($user === null || ! password_verify($this->request->getPost('password'), $user['password'])) {
            // Pesan SAMA untuk "email tidak ada" dan "password salah"
            return redirect()->to('/login')->withInput()->with('error', 'Email atau password salah.');
        }

        // 4. Berhasil: ganti ID sesi (cegah session fixation), lalu simpan data seperlunya
        session()->regenerate();
        session()->set([
            'logged_in' => true,
            'user_id'   => $user['id'],
            'nama'      => $user['nama'],
            'role'      => $user['role'],
            'is_super'  => (int) $user['is_super'] === 1,
        ]);

        $tujuan = session()->get('url_tujuan') ?? '/dashboard';
        session()->remove('url_tujuan');

        return redirect()->to($tujuan)->with('success', 'Selamat datang, ' . $user['nama'] . '!');
    }

    public function register()
    {
        if (pengaturan('registrasi_dibuka', '1') !== '1') {
            return redirect()->to('/login')->with('info', 'Pendaftaran akun baru sedang ditutup oleh admin.');
        }

        return view('auth/register');
    }

    public function store()
    {
        if (pengaturan('registrasi_dibuka', '1') !== '1') {
            return redirect()->to('/login')->with('info', 'Pendaftaran akun baru sedang ditutup oleh admin.');
        }

        // Tombol Batal pada form
        if ($this->request->getPost('aksi') === 'batal') {
            return redirect()->to('/')->with('info', 'Pendaftaran dibatalkan.');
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

        (new UserModel())->insert([
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'role'     => 'user',   // dipaksa 'user'; JANGAN ambil dari input POST
        ]);

        return redirect()->to('/login')->with('success', 'Akun berhasil dibuat. Silakan login.');
    }

    public function logout()
    {
        // destroy() menghapus SEMUA data sesi, termasuk flashdata yang baru dibuat,
        // jadi pesan "Anda sudah keluar" sengaja tidak dikirim lewat ->with().
        session()->destroy();

        return redirect()->to('/login');
    }
}
