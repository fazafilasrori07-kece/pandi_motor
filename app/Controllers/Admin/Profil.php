<?php

namespace App\Controllers\Admin;

use App\Models\ProfilBengkelModel;

class Profil extends \CodeIgniter\Controller
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('index.php/admin/login'));
        }

        $profilModel = new ProfilBengkelModel();

        $data['profil']   = $profilModel->getProfil();
        $data['username'] = session()->get('username');

        return view('admin/profil', $data);
    }

    public function update()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('index.php/admin/login'));
        }

        $profilModel = new ProfilBengkelModel();
        $profilLama  = $profilModel->getProfil();

        $data = [
            'nama_pemilik'    => $this->request->getPost('nama_pemilik'),
            'jabatan'         => $this->request->getPost('jabatan'),
            'no_hp'           => $this->request->getPost('no_hp'),
            'instagram'       => $this->request->getPost('instagram'),
            'tiktok'          => $this->request->getPost('tiktok'),
            'alamat'          => $this->request->getPost('alamat'),
            'jam_operasional' => $this->request->getPost('jam_operasional'),
            'deskripsi'       => $this->request->getPost('deskripsi'),
            'updated_at'      => date('Y-m-d H:i:s'),
        ];

        $foto = $this->request->getFile('foto');

        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $folderTujuan = FCPATH . 'uploads/profil';
            if (!is_dir($folderTujuan)) {
                mkdir($folderTujuan, 0755, true);
            }

            $namaFotoBaru = $foto->getRandomName();
            $foto->move($folderTujuan, $namaFotoBaru);
            $data['foto'] = $namaFotoBaru;

            if (!empty($profilLama['foto']) && file_exists($folderTujuan . '/' . $profilLama['foto'])) {
                unlink($folderTujuan . '/' . $profilLama['foto']);
            }
        }

        if (!empty($profilLama)) {
            $data['id'] = $profilLama['id'];
        }

        $profilModel->save($data);

        return redirect()->to(base_url('index.php/admin/profil'))->with('success', 'Profil bengkel berhasil diperbarui!');
    }
}