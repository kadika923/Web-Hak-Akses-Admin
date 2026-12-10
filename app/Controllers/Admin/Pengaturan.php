<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

/** Pengaturan tampilan & identitas website (Read + Update). */
class Pengaturan extends BaseController
{
    // Daftar kunci yang boleh diubah (whitelist)
    private const KUNCI = [
        'nama_situs', 'tagline', 'hero_judul', 'hero_teks',
        'email_kontak', 'telepon', 'alamat', 'footer',
    ];

    public function index()
    {
        $nilai = [];
        foreach (self::KUNCI as $k) {
            $nilai[$k] = pengaturan($k);
        }
        $nilai['registrasi_dibuka'] = pengaturan('registrasi_dibuka', '1');

        return view('admin/pengaturan', ['v' => $nilai]);
    }

    public function update()
    {
        if ($this->request->getPost('aksi') === 'batal') {
            return redirect()->to('/dashboard')->with('info', 'Perubahan pengaturan dibatalkan.');
        }

        $rules = [
            'nama_situs'   => 'required|min_length[3]|max_length[80]',
            'tagline'      => 'permit_empty|max_length[150]',
            'hero_judul'   => 'required|max_length[120]',
            'hero_teks'    => 'permit_empty|max_length[300]',
            'email_kontak' => 'permit_empty|valid_email|max_length[120]',
            'telepon'      => 'permit_empty|max_length[30]',
            'alamat'       => 'permit_empty|max_length[200]',
            'footer'       => 'permit_empty|max_length[200]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $tabel = db_connect()->table('pengaturan');
        foreach (self::KUNCI as $k) {
            $tabel->replace(['kunci' => $k, 'nilai' => trim((string) $this->request->getPost($k))]);
        }
        $tabel->replace([
            'kunci' => 'registrasi_dibuka',
            'nilai' => $this->request->getPost('registrasi_dibuka') === '1' ? '1' : '0',
        ]);

        return redirect()->to('/admin/pengaturan')->with('success', 'Pengaturan website berhasil disimpan.');
    }
}
