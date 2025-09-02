<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\LogModel;
use CodeIgniter\Controller;

class AuthController extends Controller
{
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/admin');
        }

        $data['title'] = 'Login - Portal Polda Kalteng';
        return view('backend/login', $data);
    }

    public function authenticate()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[100]',
            'password' => 'required|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new UserModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // 🔍 Debug: Cek input
        log_message('debug', 'Login attempt: ' . $username);

        $user = $model->where('username', $username)->first();

        if (!$user) {
            log_message('debug', 'User not found');
            return redirect()->back()->with('error', 'Username atau password salah.');
        }

        // 🔍 Debug: Cek hash
        log_message('debug', 'Stored hash: ' . $user['password']);
        log_message('debug', 'Password verify: ' . (password_verify($password, $user['password']) ? 'true' : 'false'));

        if ($user && password_verify($password, $user['password'])) {
            session()->set([
                'logged_in'  => true,
                'user_id'    => $user['id'],
                'username'   => $user['username'],
                'nama'       => $user['nama_lengkap'],
                'role'       => $user['role']
            ]);

            // Log login
            $logModel = new LogModel();
            $logModel->log($user['id'], 'Login', 'User login dari IP: ' . $this->request->getIPAddress());

            return redirect()->to('/admin')->with('success', 'Selamat datang, ' . $user['nama_lengkap'] . '!');
        } else {
            $logModel = new LogModel();
            $logModel->log(null, 'Login Gagal', 'Username: ' . $username . ' - IP: ' . $this->request->getIPAddress());

            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }
    }

    public function logout()
    {
        $nama = session()->get('nama');
        $logModel = new LogModel();
        $logModel->log(session()->get('user_id'), 'Logout', $nama . ' logout dari sistem');

        session()->destroy();

        return redirect()->to('/')->with('info', 'Anda telah logout.');
    }
}