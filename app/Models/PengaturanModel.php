<?php

namespace App\Models;

use CodeIgniter\Model;

class PengaturanModel extends Model
{
    protected $table = 'pengaturan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama_website',
        'deskripsi',
        'logo',
        'email_kontak',
        'no_telp',
        'alamat'
    ];
    protected $useTimestamps = false;

    // Ambil satu baris pengaturan (umumnya hanya 1 record)
    public function getSetting()
    {
        $result = $this->first();
        if (!$result) {
            // Jika belum ada, buat default
            $this->insert([
                'nama_website' => 'Portal Dokumentasi Polda Kalteng',
                'deskripsi'    => 'Dokumentasi kegiatan resmi Polda Kalimantan Tengah.',
                'email_kontak' => 'info@poldakalteng.go.id',
                'no_telp'      => '(0536) 123456',
                'alamat'       => 'Jl. Contoh Alamat, Palangka Raya'
            ]);
            return $this->first();
        }
        return $result;
    }

    public function updateSetting($data)
    {
        $setting = $this->first();
        if ($setting) {
            return $this->update($setting['id'], $data);
        } else {
            return $this->insert($data);
        }
    }
}