<?php

namespace App\Controllers\Admin;

use App\Models\ServiceModel;

class Servis extends \CodeIgniter\Controller
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('index.php/admin/login'));
        }

        $serviceModel = new ServiceModel();
        $data['services']  = $serviceModel->findAll();
        $data['username']  = session()->get('username');

        return view('admin/servis', $data);
    }

    public function tambah()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('index.php/admin/login'));
        }

        $serviceModel = new ServiceModel();
        $serviceModel->save([
            'nama_servis' => $this->request->getPost('nama_servis'),
            'durasi'      => $this->request->getPost('durasi'),
            'tarif'       => $this->request->getPost('tarif'),
        ]);

        return redirect()->to(base_url('index.php/admin/servis'))->with('success', 'Servis berhasil ditambahkan!');
    }

    public function hapus($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('index.php/admin/login'));
        }

        $serviceModel = new ServiceModel();
        $serviceModel->delete($id);

        return redirect()->to(base_url('index.php/admin/servis'))->with('success', 'Servis berhasil dihapus!');
    }
}