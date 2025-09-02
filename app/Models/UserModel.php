<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'user';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'username',
        'password',
        'nama_lengkap',
        'role',
        'created_at'
    ];
    protected $useTimestamps = false;
    protected $createdField = 'created_at';

    // Auto-hash password sebelum insert/update
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data): array
    {
        if (!isset($data['data']['password'])) {
            return $data;
        }

        // Jika password sudah di-hash, jangan hash lagi
        if (password_get_info($data['data']['password'])['algo'] !== 0) {
            return $data;
        }

        $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        return $data;
    }

    public function findByUsername($username)
    {
        return $this->where('username', $username)->first();
    }

    public function getAllUsersWithRole()
    {
        return $this->select('id, username, nama_lengkap, role, created_at')
                    ->orderBy('role', 'DESC')
                    ->orderBy('nama_lengkap')
                    ->findAll();
    }

    public function getPaginatedUsersWithRole($perPage = 10, $group = 'default')
    {
        return $this->select('id, username, nama_lengkap, role, created_at')
                    ->orderBy('role', 'DESC')
                    ->orderBy('nama_lengkap')
                    ->paginate($perPage, $group);
    }
}