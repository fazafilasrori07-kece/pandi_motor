<?php

namespace App\Controllers;

use App\Models\ServiceModel;

class Beranda extends \CodeIgniter\Controller
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('login'));
        }

        $serviceModel = new ServiceModel();
        $data['services'] = $serviceModel->findAll();
        $data['nama']     = session()->get('nama');

        return view('user/beranda', $data);
    }
}