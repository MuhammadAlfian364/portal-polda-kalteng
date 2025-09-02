<?php

namespace App\Controllers;

use App\Models\DokumentasiModel;
use App\Models\KategoriModel;
use App\Models\PengaturanModel;
use CodeIgniter\Controller;

class Home extends Controller
{
    public function index()
    {
        $request = service('request');
    
        // 🔍 Debug: Cek tipe $headers
        $headers = $request->getHeaders();

        if (!is_array($headers)) {
            log_message('error', 'Headers bukan array: ' . json_encode($headers));
            // dd($headers); // Hanya untuk debugging
        }
        
        $dokModel = new DokumentasiModel();
        $pengaturanModel = new PengaturanModel();

        // Ambil 6 dokumentasi terbaru
        $dokumentasi = $dokModel->select('dokumentasi.*, kategori.nama as kategori_nama')
                                ->join('kategori', 'kategori.id = dokumentasi.kategori_id', 'left')
                                ->orderBy('dokumentasi.tanggal_upload', 'DESC')
                                ->limit(6)
                                ->findAll();

        $data = [
            'title'        => 'Beranda - Portal Polda Kalteng',
            'dokumentasi'  => $dokumentasi,
            'setting'      => $pengaturanModel->getSetting()
        ];

        return view('frontend/home/beranda', $data);
    }

    public function tentang()
    {
        $pengaturanModel = new PengaturanModel();

        $data = [
            'title'   => 'Tentang Kami',
            'setting' => $pengaturanModel->getSetting()
        ];

        return view('frontend/home/tentang', $data);
    }

    public function galeri()
    {
        $dokModel = new DokumentasiModel();
        $katModel = new KategoriModel();

        $kategori_id = $this->request->getGet('kategori');
        $perPage = 6;

        // Gunakan pagination
        $dokumentasi = $dokModel->getPaginated($perPage, 'galeri', $kategori_id);
        $pager = $dokModel->pager;

        $data = [
            'title'        => 'Galeri Dokumentasi',
            'dokumentasi'  => $dokumentasi,
            'pager'        => $pager,
            'kategori'     => $katModel->findAll(),
            'selected'     => $kategori_id
        ];

        return view('frontend/home/galeri', $data);
    }

    public function detail_dokumentasi($id)
    {
        $dokModel = new DokumentasiModel();
        $katModel = new KategoriModel();

        $dok = $dokModel->select('dokumentasi.*, kategori.nama as kategori_nama')
                        ->join('kategori', 'kategori.id = dokumentasi.kategori_id', 'left')
                        ->find($id);

        if (!$dok) {
            return redirect()->to('/galeri')->with('error', 'Dokumentasi tidak ditemukan.');
        }

        $data = [
            'title' => 'Detail Dokumentasi',
            'dok'   => $dok
        ];

        return view('frontend/home/detail_dokumentasi', $data);
    }

    public function kontak()
    {
        $pengaturanModel = new PengaturanModel();

        $data = [
            'title'   => 'Kontak Kami',
            'setting' => $pengaturanModel->getSetting()
        ];

        return view('frontend/home/kontak', $data);
    }

    public function kirim_kontak()
    {
        $rules = [
            'nama'  => 'required|min_length[3]',
            'email' => 'required|valid_email',
            'pesan' => 'required|min_length[10]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Simpan ke log atau kirim email (opsional)
        $logModel = new \App\Models\LogModel();
        $logModel->log(null, 'Pesan Kontak', "Dari: {$this->request->getPost('nama')} <{$this->request->getPost('email')}> | Subjek: {$this->request->getPost('subjek')}");

        return redirect()->to('/kontak')->with('success', 'Pesan Anda berhasil dikirim. Terima kasih!');
    }
}