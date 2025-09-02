<?php

namespace App\Models;

use CodeIgniter\Model;

class LogModel extends Model
{
    protected $table = 'log_aktivitas';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id',
        'aksi',
        'deskripsi',
        'ip_address',
        'created_at'
    ];
    protected $useTimestamps = false;
    protected $createdField = 'created_at';

    // Ambil log dengan nama user (join)
    public function getWithUser()
    {
        return $this->select('log_aktivitas.*, user.username, user.nama_lengkap')
                    ->join('user', 'user.id = log_aktivitas.user_id', 'left')
                    ->orderBy('log_aktivitas.created_at', 'DESC')
                    ->findAll();
    }

    public function getPaginatedWithUser($perPage = 10, $group = 'default')
    {
        return $this->select('log_aktivitas.*, user.username, user.nama_lengkap')
                    ->join('user', 'user.id = log_aktivitas.user_id', 'left')
                    ->orderBy('log_aktivitas.created_at', 'DESC')
                    ->paginate($perPage, $group);
    }

    // Log aktivitas
    public function log($user_id, $aksi, $deskripsi)
    {
        return $this->insert([
            'user_id'     => $user_id,
            'aksi'        => $aksi,
            'deskripsi'   => $deskripsi,
            'ip_address'  => service('request')->getIPAddress(),
            'created_at'  => date('Y-m-d H:i:s')
        ]);
    }

    // Hapus log lama (opsional: bersihkan log > 3 bulan)
    public function cleanOldLogs($days = 90)
    {
        $threshold = date('Y-m-d H:i:s', strtotime("-$days days"));
        return $this->where('created_at <', $threshold)->delete();
    }
}