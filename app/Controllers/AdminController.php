<?php

namespace App\Controllers;

use App\Models\DokumentasiModel;
use App\Models\KategoriModel;
use App\Models\UserModel;
use App\Models\PengaturanModel;
use App\Models\LogModel;
use CodeIgniter\Controller;

class AdminController extends Controller
{
    public function dashboard()
    {
        $dokModel = new DokumentasiModel();
        $userModel = new UserModel();
        $logModel = new LogModel();
        $kategoriModel = new KategoriModel();

        $total_dokumentasi = $dokModel->countAll() ?? 0;
        $total_user = $userModel->countAll() ?? 0;
        $total_kategori = $kategoriModel->countAll() ?? 0;

        $logHariIni = $logModel
            ->where('DATE(created_at)', date('Y-m-d'))
            ->countAllResults() ?? 0;

        $recent_logs = $logModel->join('user', 'user.id = log_aktivitas.user_id', 'left')
                                ->select('log_aktivitas.*, user.username')
                                ->orderBy('created_at', 'DESC')
                                ->limit(5)
                                ->findAll() ?? [];

        $recent_dok = $dokModel->getWithKategori() ?? [];

        $data = [
            'title'             => 'Dashboard Admin',
            'total_dokumentasi' => $total_dokumentasi,
            'total_user'        => $total_user,
            'total_kategori'    => $total_kategori,
            'log_hari_ini'      => $logHariIni,
            'recent_logs'       => $recent_logs,
            'recent_dok'        => $recent_dok
        ];

        return view('backend/dashboard', $data);
    }

    // ===== KELOLA DOKUMENTASI =====
    public function dokumentasi()
    {
        $model = new DokumentasiModel();
        $katModel = new KategoriModel();

        $perPage = 10;
        $dokumentasi = $model->getPaginatedAdmin($perPage, 'default');
        $pager = $model->pager;

        $data = [
            'title'         => 'Kelola Dokumentasi',
            'dokumentasi'   => $dokumentasi,
            'pager'         => $pager,
            'kategori'      => $katModel->findAll()
        ];

        return view('backend/dokumentasi/index', $data);
    }

    public function form_dokumentasi($id = null)
    {
        $model = new DokumentasiModel();
        $katModel = new KategoriModel();

        $data = [
            'title'     => $id ? 'Edit Dokumentasi' : 'Tambah Dokumentasi',
            'dok'       => $id ? $model->find($id) : null,
            'kategori'  => $katModel->findAll()
        ];

        return view('backend/dokumentasi/form', $data);
    }

    public function simpan_dokumentasi()
    {
        $model = new DokumentasiModel();
        $file = $this->request->getFile('file');

        $data = [
            'judul'        => $this->request->getPost('judul'),
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'kategori_id'  => $this->request->getPost('kategori_id'),
            'tipe'         => $this->request->getPost('tipe')
        ];

        if ($file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move('uploads/dokumentasi', $fileName);
            $data['file_path'] = 'uploads/dokumentasi/' . $fileName;

            // Hapus file lama jika edit
            $id = $this->request->getPost('id');
            if ($id && $old = $model->find($id)) {
                if (file_exists($old['file_path'])) {
                    unlink($old['file_path']);
                }
            }
        }

        $id = $this->request->getPost('id');
        if ($id) {
            $model->update($id, $data);
            $action = 'Edit Dokumentasi';
        } else {
            $model->insert($data);
            $action = 'Tambah Dokumentasi';
        }

        $this->log($action, $data['judul']);
        return redirect()->to('/admin/dokumentasi')->with('success', 'Dokumentasi berhasil disimpan.');
    }

    public function hapus_dokumentasi($id)
    {
        $model = new DokumentasiModel();
        $dok = $model->find($id);

        if ($dok && file_exists($dok['file_path'])) {
            unlink($dok['file_path']);
        }

        $model->delete($id);
        $this->log('Hapus Dokumentasi', 'ID: ' . $id);
        return redirect()->to('/admin/dokumentasi')->with('success', 'Dokumentasi berhasil dihapus.');
    }

    // ===== KELOLA KATEGORI =====
    public function kategori()
    {
        $model = new KategoriModel();
        $perPage = 10;

        $kategori = $model->getPaginatedWithCount($perPage, 'default');
        $pager = $model->pager;

        $data = [
            'title'    => 'Kelola Kategori',
            'kategori' => $kategori,
            'pager'    => $pager
        ];

        return view('backend/kategori/index', $data);
    }

    public function simpan_kategori()
    {
        $model = new KategoriModel();
        $data = [
            'nama'        => $this->request->getPost('nama'),
            'deskripsi'   => $this->request->getPost('deskripsi')
        ];

        $id = $this->request->getPost('id');
        if ($id) {
            $model->update($id, $data);
            $action = 'Edit Kategori';
        } else {
            $model->insert($data);
            $action = 'Tambah Kategori';
        }

        $this->log($action, $data['nama']);
        return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil disimpan.');
    }

    public function hapus_kategori($id)
    {
        $model = new KategoriModel();
        $kat = $model->find($id);
        $model->delete($id);
        $this->log('Hapus Kategori', $kat['nama']);
        return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil dihapus.');
    }

    // ===== KELOLA USER =====
    public function user()
    {
        $model = new UserModel();
        $perPage = 10;

        $users = $model->getPaginatedUsersWithRole($perPage, 'default');
        $pager = $model->pager;

        $data = [
            'title' => 'Kelola Pengguna',
            'users' => $users,
            'pager' => $pager
        ];

        return view('backend/user/index', $data);
    }

    public function simpan_user()
    {
        $model = new UserModel();
        $rules = [
            'username' => 'required|is_unique[user.username,id,{id}]',
            'password' => 'permit_empty|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username'      => $this->request->getPost('username'),
            'nama_lengkap'  => $this->request->getPost('nama_lengkap'),
            'role'          => $this->request->getPost('role')
        ];

        $password = $this->request->getPost('password');
        if ($password) {
            $data['password'] = $password; // Akan di-hash oleh model
        }

        $id = $this->request->getPost('id');
        if ($id) {
            $model->update($id, $data);
            $action = 'Edit User';
        } else {
            $model->insert($data);
            $action = 'Tambah User';
        }

        $this->log($action, $data['username']);
        return redirect()->to('/admin/user')->with('success', 'User berhasil disimpan.');
    }

    public function hapus_user($id)
    {
        $model = new UserModel();
        $user = $model->find($id);
        $model->delete($id);
        $this->log('Hapus User', $user['username']);
        return redirect()->to('/admin/user')->with('success', 'User berhasil dihapus.');
    }

    // ===== PENGATURAN WEBSITE =====
    public function pengaturan()
    {
        $model = new PengaturanModel();
        $data = [
            'title'   => 'Pengaturan Website',
            'setting' => $model->getSetting()
        ];

        return view('backend/pengaturan/index', $data);
    }

    public function simpan_pengaturan()
    {
        $model = new PengaturanModel();
        $logo = $this->request->getFile('logo');

        $data = [
            'nama_website'    => $this->request->getPost('nama_website'),
            'deskripsi'       => $this->request->getPost('deskripsi'),
            'email_kontak'    => $this->request->getPost('email_kontak'),
            'no_telp'         => $this->request->getPost('no_telp'),
            'alamat'          => $this->request->getPost('alamat')
        ];

        if ($logo->isValid() && !$logo->hasMoved()) {
            $fileName = $logo->getRandomName();
            $logo->move('uploads/logo', $fileName);
            $data['logo'] = 'uploads/logo/' . $fileName;

            // Hapus logo lama
            $setting = $model->getSetting();
            if ($setting['logo'] && file_exists($setting['logo'])) {
                unlink($setting['logo']);
            }
        }

        $model->updateSetting($data);
        $this->log('Update Pengaturan', 'Website diperbarui');
        return redirect()->to('/admin/pengaturan')->with('success', 'Pengaturan berhasil disimpan.');
    }

    // ===== LOG AKTIVITAS =====
    public function log()
    {
        $model = new LogModel();
        $perPage = 10;

        $logs = $model->getPaginatedWithUser($perPage, 'default');
        $pager = $model->pager;

        $data = [
            'title' => 'Log Aktivitas',
            'logs'  => $logs,
            'pager' => $pager
        ];

        return view('backend/log/index', $data);
    }

    // ===== HELPERS =====
    private function logAktivitas($aksi, $deskripsi)
    {
        $logModel = new LogModel();
        $logModel->log(session()->get('user_id'), $aksi, $deskripsi);
    }
}