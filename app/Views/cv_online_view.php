<?php 
// app/Views/cv_online_view.php - VERSION FINAL WITH WORKING TOGGLE

function getSkillProgress($tingkat) {
    return match($tingkat) {
        'Pemula' => 30,
        'Menengah' => 60,
        'Mahir' => 85,
        'Expert' => 95,
        default => 50
    };
}

function adjustBrightness($color, $percent) {
    // Simple function untuk adjust color brightness
    $colors = [
        '#787CB5' => '#9a9dc7', // PHP lighter
        '#DD4814' => '#e46d44', // CodeIgniter lighter  
        '#E34F26' => '#e97252', // HTML lighter
        '#1572B6' => '#438ec9', // CSS lighter
        '#F7DF1E' => '#f9e757', // JavaScript lighter
        '#4479A1' => '#6994b4', // MySQL lighter
        '#F24E1E' => '#f5714a', // Figma lighter
        '#7952B3' => '#9475c2', // Bootstrap lighter
        '#F05032' => '#f3735a', // Git lighter
        '#FF6B6B' => '#ff8989', // UI/UX lighter
        '#4ECDC4' => '#72d7d0', // Design lighter
        '#45B7D1' => '#6ac5d9', // Teamwork lighter
        '#96CEB4' => '#abd8c2', // Problem Solving lighter
        '#6c5ce7' => '#8a7dec'  // Default purple lighter
    ];
    
    return $colors[$color] ?? lighten_color($color, $percent);
}

// Fallback function kalo warna ga ada di list
function lighten_color($color, $percent) {
    // Simple color lightening (you can remove this if too complex)
    return $color;
}

function getSkillIcon($skillName) {
    $icons = [
        'PHP' => 'fa-brands fa-php',
        'CodeIgniter' => 'fa-solid fa-fire',
        'HTML' => 'fa-brands fa-html5',
        'CSS' => 'fa-brands fa-css3-alt',
        'JavaScript' => 'fa-brands fa-js',
        'MySQL' => 'fa-solid fa-database',
        'Figma' => 'fa-brands fa-figma',
        'Bootstrap' => 'fa-brands fa-bootstrap',
        'Git' => 'fa-brands fa-git-alt',
        'UI/UX' => 'fa-solid fa-palette',
        'Design' => 'fa-solid fa-paint-brush',
        'Responsive' => 'fa-solid fa-mobile-screen',
        'Teamwork' => 'fa-solid fa-people-group',
        'Problem Solving' => 'fa-solid fa-puzzle-piece',
        'Communication' => 'fa-solid fa-comments',
        'Leadership' => 'fa-solid fa-chess-queen',
        'Web Design' => 'fa-solid fa-desktop',
        'Database' => 'fa-solid fa-table',
        'Version Control' => 'fa-solid fa-code-branch'
    ];
    
    foreach ($icons as $key => $icon) {
        if (stripos($skillName, $key) !== false) {
            return $icon;
        }
    }
    
    return 'fa-solid fa-star'; // default icon
}

function getSkillColor($skillName) {
    $colors = [
        'PHP' => '#787CB5',
        'CodeIgniter' => '#DD4814',
        'HTML' => '#E34F26',
        'CSS' => '#1572B6', 
        'JavaScript' => '#F7DF1E',
        'MySQL' => '#4479A1',
        'Figma' => '#F24E1E',
        'Bootstrap' => '#7952B3',
        'Git' => '#F05032',
        'UI/UX' => '#FF6B6B',
        'Design' => '#4ECDC4',
        'Teamwork' => '#45B7D1',
        'Problem Solving' => '#96CEB4',
        'Communication' => '#FFEAA7'
    ];
    
    foreach ($colors as $key => $color) {
        if (stripos($skillName, $key) !== false) {
            return $color;
        }
    }
    
    return '#6c5ce7'; // default color (purple)
}

function getSkillStars($tingkat) {
    $stars = [
        'Pemula' => '⭐☆☆☆',
        'Menengah' => '⭐⭐☆☆', 
        'Mahir' => '⭐⭐⭐☆',
        'Expert' => '⭐⭐⭐⭐'
    ];
    
    return $stars[$tingkat] ?? '⭐⭐☆☆';
}

// PASTIKAN SEMUA VARIABEL DIINISIALISASI UNTUK MENCEGAH ERROR
if (!isset($pribadi)) { $pribadi = []; }
if (!isset($proyek)) { $proyek = []; }
if (!isset($pengalaman)) { $pengalaman = []; }
if (!isset($pendidikan)) { $pendidikan = []; }
if (!isset($keahlian)) { $keahlian = []; }

// Data pribadi dengan fallback default
$nama = $pribadi['nama'] ?? 'Nama Anda'; 
$profesi = $pribadi['profesi'] ?? 'Profesi Anda'; 
$spesialisasi = $pribadi['spesialisasi'] ?? 'Spesialisasi';
$tagline = $pribadi['tagline'] ?? 'Tambahkan tagline yang menarik di sini.';
$email = $pribadi['email'] ?? 'email@contoh.com';
$no_hp = $pribadi['no_hp'] ?? '08xxxxxxxxxx';
$alamat = $pribadi['alamat'] ?? 'Kota Anda';
$foto_url = $pribadi['foto_url'] ?? base_url('images/placeholder.jpg'); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio & Resume | <?= $nama ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&family=Chewy&display=swap" rel="stylesheet">

<style>
    :root {
        --main-purple: #6c5ce7;      
        --light-purple-bg: #e0d9f4;  
        --pink-accent: #fd79a8;      
        --text-dark: #333333;
        --text-light: #ffffff;
        --card-bg: #ffffff;
        --darker-purple: #4c42ad; 
    }
    
    body {
        background-color: var(--light-purple-bg);
        font-family: 'Poppins', sans-serif; 
        color: var(--text-dark);
        padding: 0; 
        margin: 0;
    }

    .cv-container {
        max-width: 1200px;
        margin: 0 auto; 
        background-color: var(--card-bg);
        box-shadow: 0 0 30px rgba(0, 0, 0, 0.15); 
    }
    
    /* HEADER - DEFAULT TAMPIL */
    .full-header {
        background: linear-gradient(180deg, var(--main-purple) 0%, var(--darker-purple) 100%); 
        padding: 60px 5%;
        color: var(--text-light);
        text-align: center;
    }
    .main-title {
        font-size: 4rem; 
        font-weight: 900; 
        color: var(--pink-accent); 
        margin-bottom: 5px; 
        font-family: 'Chewy', cursive; 
    }
    .main-subtitle {
        font-size: 1.6rem; 
        font-weight: 400;
        color: var(--light-purple-bg); 
        margin-bottom: 40px;
    }
    
    .summary-box {
        background-color: var(--card-bg);
        color: var(--text-dark);
        padding: 30px;
        border-radius: 20px; 
        margin-top: 40px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3); 
        display: flex;
        align-items: center;
        text-align: left;
    }
    .profile-img-header-container {
        position: relative;
        width: 120px;
        height: 120px;
        flex-shrink: 0;
        margin-right: 30px;
    }
    .profile-img-header {
        width: 120px; 
        height: 120px;
        border-radius: 50%; 
        overflow: hidden;
        border: 4px solid var(--card-bg); 
    }
    .profile-img-header img {
        width: 100%; 
        height: 100%; 
        object-fit: cover;
    }
    
    .summary-text-info h2 {
        font-weight: 800; 
        color: var(--main-purple);
    }
    .summary-tag {
        background-color: var(--pink-accent); 
        color: var(--text-light);
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-block;
        margin-bottom: 10px;
    }
    
    /* TOMBOL ABOUT ME */
    .btn-about-me {
        background-color: var(--pink-accent); 
        color: var(--text-light);
        border-radius: 10px; 
        padding: 10px 30px; 
        transition: background-color 0.3s, transform 0.2s; 
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        border: none;
        font-weight: 600;
        margin-top: 15px;
    }
    .btn-about-me:hover {
        background-color: #ff578a; 
        transform: translateY(-2px);
        color: var(--text-light);
    }

    /* TOMBOL BACK TO HOME */
    .btn-back-home {
        background-color: var(--main-purple);
        color: var(--text-light);
        font-weight: 600;
        margin-bottom: 20px;
        transition: background-color 0.3s;
        border: none;
        padding: 10px 20px;
        border-radius: 10px;
    }
    .btn-back-home:hover {
        background-color: var(--darker-purple);
        color: var(--text-light);
    }

    /* MAIN CONTENT - DEFAULT DISEMBUNYIKAN */
    .main-content {
        padding: 40px 5%; 
        background-color: var(--card-bg);
        display: none; /* ✅ DISEMBUNYIKAN DEFAULT */
    }
    
    .info-card {
        background-color: var(--light-purple-bg);
        border-radius: 15px;
        padding: 30px;
        margin-bottom: 20px; 
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }
    
    .section-title-numbered {
        font-size: 1.8rem;
        font-weight: 900;
        color: var(--main-purple);
        margin-top: 40px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .section-title-numbered span {
        font-size: 3rem;
        color: var(--pink-accent); 
        font-weight: 900;
    }
    
    .list-item {
        border-left: 3px solid var(--pink-accent);
        padding-left: 20px;
        margin-bottom: 30px;
        position: relative;
    }
    .list-item::before {
        content: '';
        position: absolute;
        left: -11px;
        top: 0;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background-color: var(--pink-accent);
        border: 4px solid var(--card-bg);
    }
    .list-item h6 {
        font-weight: 700;
        color: var(--main-purple);
        margin-bottom: 2px;
    }
    .list-item .period {
        background-color: var(--pink-accent);
        color: var(--text-light);
        padding: 3px 10px;
        border-radius: 15px;
        font-size: 0.8rem;
        display: inline-block;
        margin-bottom: 10px;
    }

    .skill-tag {
        background-color: var(--main-purple);
        color: var(--text-light);
        padding: 4px 12px;
        border-radius: 5px;
        font-size: 0.85rem;
        display: inline-block;
        margin: 4px 4px 4px 0;
    }

    @media (max-width: 768px) {
        .main-title {
            font-size: 2.5rem;
        }
        .summary-box {
            flex-direction: column;
            text-align: center;
        }
        .profile-img-header-container {
            margin: 0 auto 20px auto;
        }
    }
</style>
</head>
<body>
    <div class="cv-container">
        
        <!-- HEADER - LANDING PAGE -->
        <div id="landing-page">
            <div class="full-header">
                <h1 class="main-title">Curriculum Vitae</h1>
                <h3 class="main-subtitle"><?= $nama ?> | <?= $profesi ?></h3>
                
                <div class="summary-box mx-auto">
                    <div class="profile-img-header-container">
                        <div class="profile-img-header">
                             <img src="<?= $foto_url ?>" alt="Foto Profil"> 
                        </div>
                    </div>

                    <div class="summary-text-info">
                        <h2>Hello!</h2>
                        <h3 class="fw-bold text-dark mb-3">I'm <?= $nama ?></h3> 
                        <span class="summary-tag"><?= $spesialisasi ?></span>
                        <p class="mt-2"><?= $tagline ?></p>
                        <div class="d-flex flex-wrap gap-3 small text-muted">
                            <span><i class="fa-solid fa-envelope me-1"></i> <?= $email ?></span>
                            <span><i class="fa-solid fa-phone me-1"></i> <?= $no_hp ?></span>
                        </div>
                        
                        <!-- ✅ TOMBOL ABOUT ME -->
                        <div class="mt-4 text-center text-md-start">
                            <button id="btn-show-about" class="btn btn-lg fw-bold btn-about-me">
                                <i class="fa-solid fa-address-card me-2"></i> About Me
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- MAIN CONTENT - DETAIL CV (DISEMBUNYIKAN DEFAULT) -->
        <div class="main-content" id="about-section">
            
            <!-- ✅ TOMBOL BACK TO HOME -->
            <button id="btn-back-home" class="btn btn-back-home">
                <i class="fa-solid fa-arrow-left me-2"></i> Back to Home
            </button>

            <div class="section-title-numbered">
                ABOUT ME <span>00</span>
            </div>
            <div class="info-card">
                <div class="row align-items-center">
                    <div class="col-md-3 text-center mb-3 mb-md-0">
                        <img src="<?= $foto_url ?>" class="img-fluid rounded-circle" style="width: 120px; height: 120px; object-fit: cover; border: 3px solid var(--pink-accent);" alt="Foto Profil">
                    </div>
                    <div class="col-md-9">
                        <h5 class="fw-bold text-dark"><?= $nama ?></h5>
                        <p class="small text-muted mb-3"><?= $profesi ?></p>
                        <p><?= $tagline ?></p>
                        <div class="d-flex flex-wrap gap-3 small text-muted mt-3">
                            <span><i class="fa-solid fa-envelope me-1"></i> <?= $email ?></span>
                            <span><i class="fa-solid fa-phone me-1"></i> <?= $no_hp ?></span>
                            <span><i class="fa-solid fa-location-dot me-2 text-danger"></i> <?= $alamat ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    
                    <!-- WORK EXPERIENCE -->
                    <div class="section-title-numbered">
                        WORK EXPERIENCES <span>01</span>
                    </div>
                    <div class="info-card p-4"> 
                        <?php if (is_array($pengalaman) && !empty($pengalaman)): ?>
                            <?php foreach ($pengalaman as $exp): ?>
                            <div class="list-item">
                                <span class="period"><i class="fa-solid fa-calendar-alt me-1"></i> <?= $exp['tahun'] ?? '' ?></span>
                                <h6><i class="fa-solid fa-briefcase me-1 text-primary"></i> <?= $exp['posisi'] ?? 'Posisi' ?></h6>
                                <p class="m-0 fw-bold"><i class="fa-solid fa-building me-1 text-info"></i> <?= $exp['institusi'] ?? 'Institusi' ?></p>
                                <?php if (!empty($exp['deskripsi'])): ?>
                                <p class="small text-muted mt-2 mb-0"><i class="fa-solid fa-circle-info me-1 text-secondary"></i> <?= $exp['deskripsi'] ?></p>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted small">Data pengalaman belum tersedia.</p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- EDUCATION - SEKARANG HARUS MUNCUL -->
<div class="section-title-numbered">
    EDUCATION <span>02</span>
</div>
<div class="info-card p-4"> 
    <?php if (is_array($pendidikan) && !empty($pendidikan)): ?>
        <?php foreach ($pendidikan as $edu): ?>
        <div class="list-item">
            <span class="period">
                <i class="fa-solid fa-calendar-alt me-1"></i> 
                <?= $edu['tahun'] ?? '' ?>
            </span>
            <h6>
                <i class="fa-solid fa-graduation-cap me-1 text-success"></i> 
                <?= $edu['institusi'] ?? 'Nama Institusi' ?>
            </h6>
            <p class="m-0 fw-bold">
                <i class="fa-solid fa-book-open me-1 text-warning"></i> 
                <?= $edu['jurusan'] ?? 'Jurusan' ?> 
                <span class="text-muted">(<?= $edu['level'] ?? '' ?>)</span>
            </p>
            
            <?php if (!empty($edu['deskripsi'])): ?>
            <p class="small text-muted mt-2 mb-0">
                <i class="fa-solid fa-circle-info me-1 text-secondary"></i> 
                <?= $edu['deskripsi'] ?>
            </p>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-muted small">Data pendidikan belum tersedia.</p>
    <?php endif; ?>
</div>

                    <!-- SKILLS -->
                    <!-- SKILLS & EXPERTISE - PROGRESS BAR WITH CUTE ICONS -->
<!-- SKILLS & EXPERTISE - PROGRESS BAR WITH CUTE ICONS -->
<div class="section-title-numbered">
    SKILLS & EXPERTISE <span>03</span>
</div>
<div class="info-card">
    <p class="small text-muted mb-4">
        <i class="fa-solid fa-lightbulb me-1 text-primary"></i> 
        Kemampuan teknis dan soft skill yang terus dikembangkan.
    </p>
    
    <?php if (is_array($keahlian) && !empty($keahlian)): ?>
        <?php foreach ($keahlian as $skill): 
            $icon = getSkillIcon($skill['nama_keahlian']);
            $color = getSkillColor($skill['nama_keahlian']);
            $progress = getSkillProgress($skill['tingkat']);
        ?>
        <div class="skill-item-with-icon mb-4">
            <div class="d-flex align-items-center mb-2">
                <div class="skill-icon-container me-3">
                    <i class="<?= $icon ?>" style="color: <?= $color ?>; font-size: 1.3rem;"></i>
                </div>
                <div class="skill-info flex-grow-1">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold skill-name"><?= $skill['nama_keahlian'] ?></h6>
                        <div class="skill-level-badge">
                            <span class="level-text"><?= $skill['tingkat'] ?></span>
                            <div class="skill-stars ms-2">
                                <?= getSkillStars($skill['tingkat']) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="progress skill-progress" style="height: 10px; border-radius: 10px;">
                <div class="progress-bar" 
                     style="width: <?= $progress ?>%; background: linear-gradient(90deg, <?= $color ?>, <?= adjustBrightness($color, 30) ?>); border-radius: 10px;"
                     role="progressbar" 
                     aria-valuenow="<?= $progress ?>" 
                     aria-valuemin="0" 
                     aria-valuemax="100">
                    <div class="progress-text"><?= $progress ?>%</div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-muted small">Data keahlian sedang diperbarui.</p>
    <?php endif; ?>
</div>
                    <!-- PROJECTS -->
                    <!-- PROJECTS & PORTFOLIO - UDAH RAPI -->
<div class="section-title-numbered">
    PROJECTS & PORTFOLIO <span>04</span>
</div>
<div class="info-card p-4"> 
    <?php if (is_array($proyek) && !empty($proyek)): ?>
        <?php foreach ($proyek as $proj): ?>
        <div class="list-item">
            <span class="period"><i class="fa-solid fa-calendar-alt me-1"></i> <?= $proj['tahun'] ?? 'Tahun' ?></span>
            <h6><i class="fa-solid fa-laptop-code me-1 text-danger"></i> <?= $proj['nama'] ?? 'Nama Proyek' ?></h6>
            
            <?php if (!empty($proj['deskripsi'])): ?>
            <p class="small text-muted mt-2 mb-0">
                <i class="fa-solid fa-circle-info me-1 text-secondary"></i> <?= $proj['deskripsi'] ?>
            </p>
            <?php endif; ?>
            
            <!-- Optional: Tambahan info teknologi yang digunakan -->
            <?php if (!empty($proj['teknologi'])): ?>
            <div class="mt-2">
                <span class="badge bg-primary me-1">
                    <i class="fa-solid fa-tools me-1"></i> <?= $proj['teknologi'] ?>
                </span>
            </div>
            <?php endif; ?>
            
            <!-- Optional: Link project jika ada -->
            <?php if (!empty($proj['link'])): ?>
            <div class="mt-2">
                <a href="<?= $proj['link'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="fa-solid fa-external-link-alt me-1"></i> Lihat Project
                </a>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-muted small">Data proyek belum tersedia.</p>
    <?php endif; ?>
</div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // ✅ SIMPLE & WORKING TOGGLE FUNCTION
        document.addEventListener('DOMContentLoaded', function() {
            const landingPage = document.getElementById('landing-page');
            const aboutSection = document.getElementById('about-section');
            const btnShowAbout = document.getElementById('btn-show-about');
            const btnBackHome = document.getElementById('btn-back-home');

            // Function untuk show About Section
            function showAboutSection() {
                if (landingPage) landingPage.style.display = 'none';
                if (aboutSection) aboutSection.style.display = 'block';
                window.scrollTo(0, 0);
            }

            // Function untuk show Landing Page
            function showLandingPage() {
                if (aboutSection) aboutSection.style.display = 'none';
                if (landingPage) landingPage.style.display = 'block';
                window.scrollTo(0, 0);
            }

            // Event Listeners
            if (btnShowAbout) {
                btnShowAbout.addEventListener('click', showAboutSection);
            }

            if (btnBackHome) {
                btnBackHome.addEventListener('click', showLandingPage);
            }

            // ✅ Default state - Show Landing Page, Hide About Section
            showLandingPage();
        });
    </script>
</body>
</html>