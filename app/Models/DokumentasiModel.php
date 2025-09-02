<?php

namespace App\Models;

use CodeIgniter\Model;

class DokumentasiModel extends Model
{
    protected $table = 'dokumentasi';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'judul',
        'deskripsi',
        'kategori_id',
        'tipe',
        'file_path',
        'tanggal_upload'
    ];
    protected $useTimestamps = false;
    protected $createdField = 'tanggal_upload';
    protected $updatedField = null;

    // Relasi: Ambil data dengan kategori
    public function getWithKategori()
    {
        return $this->select('dokumentasi.*, kategori.nama as kategori_nama')
                    ->join('kategori', 'kategori.id = dokumentasi.kategori_id', 'left')
                    ->orderBy('dokumentasi.tanggal_upload', 'DESC')
                    ->findAll();
    }

    public function findById($id)
    {
        return $this->where('id', $id)->first();
    }

    public function getPaginated($perPage = 10, $group = 'default', $kategori_id = null)
    {
        $builder = $this->select('dokumentasi.*, kategori.nama as kategori_nama')
                        ->join('kategori', 'kategori.id = dokumentasi.kategori_id', 'left')
                        ->orderBy('dokumentasi.tanggal_upload', 'DESC');

        if ($kategori_id) {
            $builder->where('dokumentasi.kategori_id', $kategori_id);
        }

        return $builder->paginate($perPage, $group);
    }

    public function getPaginatedAdmin($perPage = 10, $group = 'default')
    {
        return $this->select('dokumentasi.*, kategori.nama as kategori_nama')
                    ->join('kategori', 'kategori.id = dokumentasi.kategori_id', 'left')
                    ->orderBy('dokumentasi.tanggal_upload', 'DESC')
                    ->paginate($perPage, $group);
    }
}