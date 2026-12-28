<?php

namespace App\Controllers;

// 1. Tambahkan baris ini di atas agar bisa menggunakan EmailHelper
use App\Libraries\EmailHelper;
use App\Models\ProfilBengkelModel;

class Home extends BaseController
{
    public function index()
    {
        return view('welcome_message');
    }

    public function tentang()
    {
        return view('tentang');
    }

    public function blog()
    {
        return view('blog');
    }

    public function kontak()
    {
        $profilModel = new ProfilBengkelModel();

        $data['profil'] = $profilModel->getProfil();

        return view('kontak', $data);
    }

    public function simpanPenilaian()
    {
        $db = \Config\Database::connect();
        
        $data = [
            'nama'     => $this->request->getPost('nama'),
            'rating'   => $this->request->getPost('rating'),
            'komentar' => $this->request->getPost('komentar')
        ];
        
        // 1. Simpan ke database
        $db->table('penilaian')->insert($data);

        // 2. Kirim Email menggunakan EmailHelper (Library yang sudah Anda buat)
        $to = 'cangkemedewe@gmail.com'; // Email admin Anda
        $subject = 'Ada Penilaian Baru di Pandi Motor!';
        $body = "
            <h3>Ada Pelanggan Baru Memberi Penilaian!</h3>
            <p><b>Nama:</b> {$data['nama']}</p>
            <p><b>Rating:</b> {$data['rating']} Bintang</p>
            <p><b>Komentar:</b><br>{$data['komentar']}</p>
        ";
        
        // Memanggil fungsi dari EmailHelper
        EmailHelper::send($to, $subject, $body);

        // 3. Kembali ke halaman tentang dengan pesan sukses
        return redirect()->to(base_url('tentang'))->with('success', 'Terima kasih atas penilaian Anda!');
    }
}