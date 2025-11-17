-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 17, 2025 at 01:31 AM
-- Server version: 11.4.4-MariaDB-log
-- PHP Version: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_cv_firginia`
--

-- --------------------------------------------------------

--
-- Table structure for table `biodata`
--

CREATE TABLE `biodata` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `profesi` varchar(150) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `biodata`
--

INSERT INTO `biodata` (`id`, `nama`, `profesi`, `deskripsi`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `email`, `telepon`) VALUES
(1, 'Firginia Lahwa Sakira', 'Web Development | UI/UX Design', 'Saya merupakan Mahasiswa Teknik Informatika S1 yang berdedikasi tinggi dengan fokus mendalam pada pengembangan sistem yang berpusat pada pengguna (user-centric), khususnya dalam ranah UI/UX Design dan Data Analysis. Didukung pengalaman sebagai pengurus organisasi, saya mampu menerjemahkan kebutuhan bisnis menjadi fitur aplikasi yang intuitif, efektif, dan memiliki dampak nyata pada produktivitas tim.', 'Bandung', '2005-07-26', 'Perum Pesona Limbangan GG.melati No A4, sukaraja Sukabumi', 'Lahwasakirafirginia@gmail.com', '081381596579');

-- --------------------------------------------------------

--
-- Table structure for table `keahlian`
--

CREATE TABLE `keahlian` (
  `id` int(11) NOT NULL,
  `nama_keahlian` varchar(100) NOT NULL,
  `tingkat` enum('Pemula','Menengah','Mahir','Expert') DEFAULT 'Menengah'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `keahlian`
--

INSERT INTO `keahlian` (`id`, `nama_keahlian`, `tingkat`) VALUES
(1, 'Desain UI/UX', 'Menengah'),
(2, 'PHP CodeIgniter', 'Menengah'),
(3, 'HTML & CSS', 'Mahir'),
(4, 'JavaScript', 'Menengah'),
(5, 'MySQL Database', 'Menengah'),
(6, 'Figma', 'Menengah'),
(7, 'Bootstrap', 'Mahir'),
(8, 'Git Version Control', 'Menengah'),
(9, 'Responsive Web Design', 'Mahir'),
(10, 'Teamwork & Collaboration', 'Mahir'),
(11, 'Problem Solving', 'Mahir');

-- --------------------------------------------------------

--
-- Table structure for table `pendidikan`
--

CREATE TABLE `pendidikan` (
  `id` int(11) NOT NULL,
  `jenjang` varchar(100) DEFAULT NULL,
  `instansi` varchar(150) DEFAULT NULL,
  `tahun_mulai` year(4) DEFAULT NULL,
  `tahun_selesai` year(4) DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendidikan`
--

INSERT INTO `pendidikan` (`id`, `jenjang`, `instansi`, `tahun_mulai`, `tahun_selesai`, `keterangan`) VALUES
(1, 'Teknik Komputer Jaringan', 'SMK Yasti 1 Cisaat', 2020, 2023, 'Aktif di SMK dengan mengikuti Organisasi siswa intra sekolah'),
(2, 'S1 Teknik Informatika', 'Universitas Muhammadiyah Sukabumi', 2023, 2027, 'Aktif di UMMI dengan mengikuti Organisasi Himpunan Saintek');

-- --------------------------------------------------------

--
-- Table structure for table `pengalaman`
--

CREATE TABLE `pengalaman` (
  `id` int(11) NOT NULL,
  `posisi` varchar(100) DEFAULT NULL,
  `tempat` varchar(150) DEFAULT NULL,
  `tahun` varchar(20) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengalaman`
--

INSERT INTO `pengalaman` (`id`, `posisi`, `tempat`, `tahun`, `deskripsi`) VALUES
(1, 'Sekretaris 1', 'Himpunan Mahasiswa Teknik Informatika', '2024-2025', 'Mengelola surat-menyurat dan arsip internal himpunan. Memastikan semua dokumen tercatat rapi.'),
(2, 'Sekretaris Umum', 'Hari teknik Informatika ', '2025', 'Bertanggung jawab atas seluruh administrasi, jadwal rapat, dan dokumentasi acara besar.');

-- --------------------------------------------------------

--
-- Table structure for table `proyek`
--

CREATE TABLE `proyek` (
  `id` int(11) NOT NULL,
  `nama` varchar(200) NOT NULL,
  `tahun` varchar(20) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `teknologi` varchar(200) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `proyek`
--

INSERT INTO `proyek` (`id`, `nama`, `tahun`, `deskripsi`, `teknologi`, `link`) VALUES
(1, 'Sistem Informasi Akademik Web', '2024', 'Pengembangan dashboard akademik menggunakan CodeIgniter 4 dan MySQL', 'CodeIgniter, MySQL, Bootstrap', 'https://github.com/username/project-academic'),
(2, 'Aplikasi Mobile E-commerce UI/UX', '2023', 'Perancangan antarmuka pengguna untuk aplikasi belanja online menggunakan Figma', 'Figma, UI/UX Design', 'https://www.figma.com/project-link');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `biodata`
--
ALTER TABLE `biodata`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `keahlian`
--
ALTER TABLE `keahlian`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pendidikan`
--
ALTER TABLE `pendidikan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengalaman`
--
ALTER TABLE `pengalaman`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `proyek`
--
ALTER TABLE `proyek`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `biodata`
--
ALTER TABLE `biodata`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `keahlian`
--
ALTER TABLE `keahlian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `pendidikan`
--
ALTER TABLE `pendidikan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pengalaman`
--
ALTER TABLE `pengalaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `proyek`
--
ALTER TABLE `proyek`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
