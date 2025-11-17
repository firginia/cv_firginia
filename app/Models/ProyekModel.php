<?php

namespace App\Models;

use CodeIgniter\Model;

class ProyekModel extends Model
{
    protected $table      = 'proyek';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = ['nama', 'tahun', 'deskripsi', 'teknologi', 'link'];

    public function getAllProyek()
    {
        return $this->orderBy('tahun', 'DESC')->findAll();
    }
}