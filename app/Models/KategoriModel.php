<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama',
        'deskripsi'
    ];
    protected $useTimestamps = false;

    public function getAllWithCount()
    {
        return $this->select('kategori.*, COUNT(dokumentasi.id) as jumlah_dok')
                    ->join('dokumentasi', 'dokumentasi.kategori_id = kategori.id', 'left')
                    ->groupBy('kategori.id')
                    ->orderBy('kategori.nama')
                    ->get()
                    ->getResultArray();
    }

    public function getPaginatedWithCount($perPage = 10, $group = 'default')
    {
        return $this->select('kategori.*, COUNT(dokumentasi.id) as jumlah_dok')
                    ->join('dokumentasi', 'dokumentasi.kategori_id = kategori.id', 'left')
                    ->groupBy('kategori.id')
                    ->orderBy('kategori.nama')
                    ->paginate($perPage, $group);
    }
}