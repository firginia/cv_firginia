<?php

namespace App\Models;

use CodeIgniter\Model;

class KeahlianModel extends Model
{
    protected $table      = 'keahlian';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = ['nama_keahlian', 'tingkat'];

    /**
     * Fungsi untuk mengambil semua data keahlian.
     */
    public function getAllKeahlian()
    {
        return $this->orderBy('id', 'ASC')->findAll();
    }

    /**
     * Fungsi untuk mengambil keahlian berdasarkan tingkat.
     */
    public function getKeahlianByTingkat($tingkat)
    {
        return $this->where('tingkat', $tingkat)->findAll();
    }
}