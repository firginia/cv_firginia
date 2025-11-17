<?php 
namespace App\Controllers;

// Panggil KETIGA model
use App\Models\CvModel; 
use App\Models\PengalamanModel; 
use App\Models\PendidikanModel;
use App\Models\KeahlianModel; // ✅ TAMBAH INI
use App\Models\ProyekModel; // ✅ TAMBAH INI

class CvController extends BaseController
{
    public function index()
{
    // 1. Buat "koneksi" ke semua Model
    $bioModel = new CvModel();
    $pengalamanModel = new PengalamanModel(); 
    $pendidikanModel = new PendidikanModel();
    $keahlianModel = new KeahlianModel(); // ✅ TAMBAH INI
    
    // 2. Ambil data biodata dari database
    $biodata = $bioModel->getBiodata(1);

    if (!$biodata) {
        $biodata = [
            'nama' => 'Data Tidak Ditemukan', 'profesi' => '', 'deskripsi' => '',
            'email' => '', 'telepon' => '', 'alamat' => 'Kota Tidak Ditemukan',
        ];
    }

    // 3. DATA PRIBADI (Header) - DINAMIS
    $data['pribadi'] = [
        'nama'         => $biodata['nama'],
        'profesi'      => $biodata['profesi'], 
        'spesialisasi' => $biodata['profesi'], 
        'tagline'      => $biodata['deskripsi'],
        'email'        => $biodata['email'],     
        'no_hp'        => $biodata['telepon'],   
        'alamat'       => $biodata['alamat'],
        'foto_url'     => base_url('image/firginia_profil..jpg') 
    ];
    
    // 4. DATA PENGALAMAN (01 - Work Experiences) - DINAMIS
    $data['pengalaman'] = $pengalamanModel->getAllPengalaman();
    
    // 5. DATA PENDIDIKAN (02 - Education) - DINAMIS
    $data['pendidikan'] = $pendidikanModel->getAllPendidikan();

    // 6. DATA KEAHLIAN (03 - Skills & Expertise) - ✅ SEKARANG DINAMIS
    $data['keahlian'] = $keahlianModel->getAllKeahlian();
    
    // 7. DATA PROYEK (04 - Projects & Portfolio) - MASIH DUMMY
    // Di dalam method index()
$proyekModel = new ProyekModel();
$data['proyek'] = $proyekModel->getAllProyek();
    
    // Kirim data ke view
    return view('cv_online_view', $data);
}
}