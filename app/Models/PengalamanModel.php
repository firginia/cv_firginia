<?php

namespace App\Models;

use CodeIgniter\Model;

class PengalamanModel extends Model
{
    protected $table      = 'pengalaman';    // Nama tabel di database
    protected $primaryKey = 'id';         
    protected $returnType = 'array';      

    // Kolom yang boleh diisi
    protected $allowedFields = ['posisi', 'tempat', 'tahun', 'deskripsi'];

    /**
     * Fungsi untuk mengambil semua data pengalaman.
     */
    public function getAllPengalaman()
    {
        // Kita select() untuk ganti nama kolom 'tempat' jadi 'institusi'
        // biar cocok sama View-nya.
        // Kita urutkan berdasarkan 'tahun' DESC (terbaru dulu)
        return $this->select('id, posisi, tempat AS institusi, tahun, deskripsi')
                    ->orderBy('tahun', 'DESC') 
                    ->findAll();
    }
}