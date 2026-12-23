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
        'tentang_judul', 'tentang_isi', 'visi', 'misi',
    ];

    /**
     * Pengaturan website HANYA untuk Admin Kampus. Admin biasa (mis. Budi, Dika)
     * ditolak di sini walau mengetik URL-nya langsung.
     */
    private function tolak()
    {
        if (! adalah_super()) {
            return redirect()->to('/dashboard')
                ->with('error', 'Pengaturan website hanya dapat diubah oleh Admin Kampus.');
        }
        return null;
    }

    public function index()
    {
        if ($r = $this->tolak()) {
            return $r;
        }

        $nilai = [];
        foreach (self::KUNCI as $k) {
            $nilai[$k] = pengaturan($k);
        }
        $nilai['registrasi_dibuka'] = pengaturan('registrasi_dibuka', '1');

        return view('admin/pengaturan', ['v' => $nilai]);
    }

    public function update()
    {
        if ($r = $this->tolak()) {
            return $r;
        }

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
            'tentang_judul' => 'required|max_length[100]',
            'tentang_isi'  => 'permit_empty|max_length[3000]',
            'visi'         => 'permit_empty|max_length[500]',
            'misi'         => 'permit_empty|max_length[1000]',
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
