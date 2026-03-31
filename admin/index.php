<?php
require 'header.php';

$stmt = $pdo->query("SELECT COUNT(*) FROM experiences");
$expCount = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM certificates");
$certCount = $stmt->fetchColumn();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Dasbor Admin</h3>
</div>

<!-- Bento Box Dashboard -->
<div class="row g-4 mb-4">
    <!-- Big Bento Box -->
    <div class="col-md-8">
        <div class="card h-100 border-0 shadow-sm" style="background: linear-gradient(135deg, rgba(2, 139, 239, 0.1) 0%, rgba(255,255,255,1) 100%);">
            <div class="card-body p-5 d-flex flex-column justify-content-center">
                <h2 class="fw-bold mb-3" style="color: var(--bg-dark);">Selamat Datang di Ruang Kerja Anda</h2>
                <p class="text-muted fs-5 mb-4">Kelola portofolio berdesain Bento-box Anda, unggah galeri visual, dan atur struktur rekam jejak digital Anda langsung dari sini dengan mudah.</p>
                <div>
                    <a href="hero.php" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">Ubah Visual Utama</a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Small Metric Bento -->
    <div class="col-md-4">
        <div class="row g-4">
            <div class="col-12">
                <div class="card h-100 mb-0 border-0 shadow-sm" style="background: white;">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-lightning-charge fs-3 text-warning"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1 text-uppercase fw-semibold" style="letter-spacing: 1px; font-size: 0.8rem;">Kegiatan</h6>
                            <h3 class="fw-bold mb-0"><?= $expCount ?> <span class="fs-6 fw-normal text-muted ms-1">Records</span></h3>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-12">
                <div class="card h-100 mb-0 border-0 shadow-sm" style="background: white;">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-award fs-3 text-info"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1 text-uppercase fw-semibold" style="letter-spacing: 1px; font-size: 0.8rem;">Certifications</h6>
                            <h3 class="fw-bold mb-0"><?= $certCount ?> <span class="fs-6 fw-normal text-muted ms-1">Awards</span></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Third Row Bento -->
    <div class="col-md-6">
         <div class="card h-100 border-0 shadow-sm">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-award fs-3 text-success"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 text-uppercase fw-semibold" style="letter-spacing: 1px; font-size: 0.8rem;">Certifications</h6>
                    <h3 class="fw-bold mb-0"><?= $certCount ?> <span class="fs-6 fw-normal text-muted ms-1">Awards</span></h3>
                </div>
                <div class="ms-auto">
                    <a href="certificates.php" class="btn btn-sm btn-outline-secondary rounded-pill">Manage</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
         <div class="card h-100 border-0 shadow-sm">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-instagram fs-3" style="color: #e1306c;"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 text-uppercase fw-semibold" style="letter-spacing: 1px; font-size: 0.8rem;">About Gallery</h6>
                    <h3 class="fw-bold mb-0 fs-5 text-dark">Social Highlights</h3>
                </div>
                <div class="ms-auto">
                    <a href="about.php" class="btn btn-sm btn-outline-secondary rounded-pill">Edit Layout</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
