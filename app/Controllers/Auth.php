<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends \CodeIgniter\Controller
{
    public function login()
    {
        return view('auth/login');
    }

    public function loginPost()
    {
        $userModel = new UserModel();
        $no_hp     = $this->request->getPost('no_hp');
        $password  = $this->request->getPost('password');

        $user = $userModel->where('no_hp', $no_hp)->first();

        if ($user && password_verify($password, $user['password'])) {
            session()->set([
                'user_id'   => $user['id'],
                'nama'      => $user['nama'],
                'logged_in' => true,
                'role'      => 'user'
            ]);
            return redirect()->to('/beranda');
        }

        return redirect()->back()->with('error', 'Nomor HP atau password salah!');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function registerPost()
    {
        $userModel = new UserModel();

        $userModel->save([
            'nama'     => $this->request->getPost('nama'),
            'no_hp'    => $this->request->getPost('no_hp'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
        ]);

        return redirect()->to('/login')->with('success', 'Akun berhasil dibuat! Silakan login.');
    }

    public function logout()
    {
        // Menghapus seluruh session user
        session()->destroy();
        
        // Mengarahkan ke landing page (/)
        return redirect()->to(base_url('/'));
    }
}