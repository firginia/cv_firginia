<?php

namespace App\Models; // <-- Pastikan namespace-nya ada

use CodeIgniter\Model; // <-- Gunakan Model bawaan CodeIgniter

class CvModel extends Model // <-- Ganti jadi 'extends Model'
{
    /**
     * Konfigurasi untuk tabel 'biodata'
     */
    protected $table      = 'biodata';    // Nama tabel di database
    protected $primaryKey = 'id';         // Primary key tabel
    protected $returnType = 'array';      // Kita minta hasilnya dalam bentuk array

    // Kolom-kolom yang boleh diisi atau di-update
    // (Penting untuk keamanan pas input data nanti)
    protected $allowedFields = [
        'nama', 'profesi', 'deskripsi', 'tempat_lahir', 
        'tanggal_lahir', 'alamat', 'email', 'telepon'
    ];

    /**
     * Fungsi baru untuk mengambil data biodata
     * Kita asumsikan data Firginia itu punya id = 1
     */
    public function getBiodata($id = 1)
    {
        // 'find($id)' adalah fungsi sakti CI4
        // untuk mencari data berdasarkan Primary Key (id)
        return $this->find($id);
    }

    // Nanti kita tambahkan fungsi lain di sini
    // seperti getPengalaman(), getPendidikan(), dll.
}