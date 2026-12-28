<?php

namespace App\Controllers;

use App\Models\AdminModel;

class AdminAuth extends \CodeIgniter\Controller
{
    // LANDING PAGE ADMIN
    public function index()
    {
        return view('admin/landing');
    }

    // LOGIN ADMIN
    public function login()
    {
        return view('admin/login');
    }

    public function loginPost()
    {
        $adminModel = new AdminModel();
        $username   = $this->request->getPost('username');
        $password   = $this->request->getPost('password');

        $admin = $adminModel->where('username', $username)->first();

        if ($admin && password_verify($password, $admin['password'])) {

            session()->set([
                'admin_id'  => $admin['id'],
                'username'  => $admin['username'],
                'logged_in' => true,
                'role'      => 'admin'
            ]);

            return redirect()->to(base_url('index.php/admin/dashboard'));
        }

        return redirect()->back()->with('error','Username atau password salah!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('index.php/admin'));
    }
}