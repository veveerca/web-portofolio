<?php
require 'db.php';

// Settings
$settings = [];
$stmt = $pdo->query("SELECT * FROM portfolio_settings");
while($row = $stmt->fetch()) { $settings[$row['key_name']] = $row['value_text']; }

// Media & Tags
$heroMedia = $pdo->query("SELECT * FROM hero_media ORDER BY id DESC LIMIT 1")->fetch();
$aboutMedia = $pdo->query("SELECT * FROM about_media ORDER BY id DESC")->fetchAll();
$hashtags = $pdo->query("SELECT * FROM about_hashtags ORDER BY id ASC")->fetchAll();

// Experiences
$experiences = $pdo->query("SELECT * FROM experiences ORDER BY order_idx ASC, id DESC")->fetchAll();

// Projects (Categorized)
$projBawaslu = $pdo->query("SELECT * FROM projects WHERE category = 'Bawaslu' ORDER BY order_idx ASC")->fetchAll();
$projGSA = $pdo->query("SELECT * FROM projects WHERE category = 'Google Student Ambassador' ORDER BY order_idx ASC")->fetchAll();
$projTiolpisan = $pdo->query("SELECT * FROM projects WHERE category = 'Tiolpisan' ORDER BY order_idx ASC")->fetchAll();
$projAcademic = $pdo->query("SELECT * FROM projects WHERE category = 'Campus Projects' ORDER BY order_idx ASC")->fetchAll();

// Certificates
$certificates = $pdo->query("SELECT * FROM certificates ORDER BY order_idx ASC, id DESC")->fetchAll();

function getProjectMedia($pdo, $projectId) {
    $stmt = $pdo->prepare("SELECT * FROM project_media WHERE project_id = ? ORDER BY id DESC");
    $stmt->execute([$projectId]);
    return $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($settings['hero_title'] ?? 'Verocana Nanda | Portofolio') ?></title>
    <!-- Modern Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css?v=<?= time() ?>">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <!-- Nav (Glassmorphism) -->
    <nav>
        <div class="logo">V<span>N.</span></div>
        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About Me</a></li>
            <li><a href="#portofolio">Portfolios</a></li>
            <li><a href="#certificates">Certificates</a></li>
            <li><a href="#contact">Contact</a></li>
            <li><a href="https://instagram.com/veveerca" target="_blank" class="nav-social" style="color: var(--accent);"><i class="fab fa-instagram"></i></a></li>
        </ul>
    </nav>

    <!-- Hal 1: Beranda -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Leading with Logic<br><span>Inspiring with Creativity</span></h1>
            <h3><?= htmlspecialchars($settings['hero_title'] ?? 'Halo, saya Verocana Nanda!') ?></h3>
            <p><?= nl2br(htmlspecialchars($settings['hero_desc'] ?? 'Menggabungkan logika Sistem Informasi dan ketajaman analisis Akuntansi untuk memimpin tim, mengeksekusi campaign digital, dan menciptakan solusi berbasis teknologi yang berdampak nyata.')) ?></p>
            <div class="hero-buttons">
                <a href="#portofolio" class="btn btn-primary">Explore My Work</a>
                <a href="#contact" class="btn btn-outline">Let's Connect</a>
            </div>
        </div>
        <div class="hero-visual">
            <div class="shape-blob"></div>
            <?php if ($heroMedia): $path = str_replace('../', '', $heroMedia['file_path']); ?>
                <?php if ($heroMedia['type'] == 'video'): ?>
                    <video src="<?= htmlspecialchars($path) ?>" autoplay muted loop playsinline></video>
                <?php else: ?>
                    <img src="<?= htmlspecialchars($path) ?>" alt="Profil Verocana Nanda">
                <?php endif; ?>
            <?php else: ?>
                <!-- Fallback gradient styling if no upload -->
                <div style="width: 400px; height: 500px; background: linear-gradient(135deg, var(--bg-dark) 0%, var(--accent) 100%); border-radius: 30px; box-shadow: var(--shadow-lg); display: flex; flex-direction: column; align-items: center; justify-content: center; color: rgba(255,255,255,0.9); font-size: 1.1rem; text-align: center; padding: 30px;">
                    <i class="fas fa-user-circle mb-3" style="font-size: 3rem;"></i>
                    Unggah Visual Anda di Panel Admin
                </div>
            <?php endif; ?>
        </div>
    </section>
    <!-- Hal 2: Tentang Saya (Dipindahkan ke sini) -->
    <section id="about">
        <div class="about-text-center">
            <div class="hashtag-pills">
                <?php foreach ($hashtags as $tag): ?>
                    <span class="pill">#<?= htmlspecialchars($tag['hashtag']) ?></span>
                <?php endforeach; ?>
            </div>
            <p><?= nl2br(htmlspecialchars($settings['about_desc1'] ?? 'Keseimbangan antara pemikiran analitis dan eksekusi kreatif adalah fondasi utama saya...')) ?></p>
            <p><?= nl2br(htmlspecialchars($settings['about_desc2'] ?? 'Mulai dari memimpin tim dalam organisasi kepemudaan hingga mengelola acara publik...')) ?></p>
        </div>
        
        <div style="text-align: center; margin-top: 50px; margin-bottom: 30px;">
            <h3 style="font-size: 2.2rem; font-weight: 700; color: var(--bg-dark);">Behind the Scenes <i class="fab fa-instagram ms-2" style="color: var(--accent);"></i></h3>
            <p style="color: var(--text-muted); font-size: 1.1rem;">A look into my day-to-day work executing campaigns, hosting events, and documenting my work activities.</p>
        </div>
        
        <div class="asymmetric-grid">
            <?php foreach ($aboutMedia as $media): $path = str_replace('../', '', $media['file_path']); ?>
                <div class="asymmetric-item" style="cursor: pointer;" onclick="openLightbox('<?= $path ?>', 'Di Balik Layar', '<?= $media['type'] ?>')">
                    <?php if ($media['type'] == 'video'): ?>
                        <video src="<?= htmlspecialchars($path) ?>" style="pointer-events: none;" autoplay muted loop playsinline></video>
                    <?php else: ?>
                        <img src="<?= htmlspecialchars($path) ?>" alt="Galeri Beranda">
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <?php 
    // Data seluruh kegiatan & portofolio (Kini bersumber dari tabel utama: experiences)
    $allActivities = $experiences;
    ?>
    
    <!-- Kepemimpinan dan Kegiatan (Bento Box - All Merged) -->
    <section id="leadership">
        <div class="section-header">
            <h2>Leadership & Experiences</h2>
            <p>A track record of leading teams, managing resources, and executing impactful youth initiatives.</p>
        </div>
        
        <div class="bento-grid">
            <?php foreach ($allActivities as $act): ?>
            <div class="bento-box">
                <h3><?= htmlspecialchars($act['title']) ?></h3>
                <h5 style="color: var(--accent); font-weight: 600; font-size: 1.1rem; margin-bottom: 5px;"><?= htmlspecialchars($act['role']) ?></h5>
                <?php if(!empty($act['period'])): ?>
                <span style="display: block; font-size: 0.9rem; color: var(--text-muted); margin-bottom: 15px; font-weight: 500;"><i class="fas fa-calendar-alt" style="margin-right: 8px;"></i><?= htmlspecialchars($act['period']) ?></span>
                <?php endif; ?>
                <p><?= htmlspecialchars($act['description']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Dokumentasi Kegiatan & Hasil Project Slides -->
    <section id="portofolio" style="background: rgba(2, 139, 239, 0.05); display: flex; align-items: center; justify-content: center; min-height: 100vh;">
        <div class="section-header" style="margin-bottom: 0;">
            <i class="fas fa-camera-retro" style="font-size: 4.5rem; color: var(--accent); margin-bottom: 25px; display: block;"></i>
            <h2 style="font-size: 3.8rem; margin-bottom: 20px; letter-spacing: -1.5px;">Project & Event<br>Documentations</h2>
            <p style="font-size: 1.25rem;">A visual collection of every journey, strategy execution, and memorable moment.</p>
        </div>
    </section>
    
    <section id="portofolio-gallery" style="background: rgba(2, 139, 239, 0.02); display: block; padding-top: 80px; padding-bottom: 80px;">
        <div style="max-width: 1300px; margin: 0 auto; width: 100%;">
            <?php foreach ($allActivities as $act): 
                $mStmt = $pdo->prepare("SELECT * FROM experience_media WHERE experience_id = ? ORDER BY id ASC");
                $mStmt->execute([$act['id']]);
                $medias = $mStmt->fetchAll();
                if (empty($medias)) continue;
            ?>
            <div style="margin-bottom: 90px;">
                <div class="section-header" style="margin-bottom: 40px;">
                    <h2 style="font-size: 2.2rem;"><?= htmlspecialchars($act['title']) ?></h2>
                </div>
                <div class="media-gallery-grid">
                    <?php foreach($medias as $media): $path = str_replace('../', '', $media['file_path']); ?>
                        <div class="media-gallery-item" onclick="openLightbox('<?= $path ?>', '<?= htmlspecialchars(addslashes($act['title'])) ?>', '<?= $media['type'] ?>')">
                            <?php if ($media['type'] == 'video'): ?>
                                <video src="<?= htmlspecialchars($path) ?>" style="width: 100%; height: 100%; object-fit: cover; pointer-events: none;"></video>
                                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; background: rgba(0,0,0,0.4); border-radius: 50%; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;"><i class="fas fa-play"></i></div>
                            <?php else: ?>
                                <img src="<?= htmlspecialchars($path) ?>" style="width: 100%; height: 100%; object-fit: cover; transition: 0.4s;" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'">
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Tentang Saya sudah dipindahkan ke atas beranda -->

    <!-- (Old individual project sections removed as they are now merged) -->

    <!-- Hal 6: Portfolio Academic (Dipindahkan ke atas) -->

    <!-- Hal 7: Certificates -->
    <?php if(!empty($certificates)): ?>
    <section id="certificates" style="background: rgba(255,255,255,0.5);">
        <div class="section-header">
            <h2>Achievements & Certifications</h2>
            <p>Validation of technical competencies, language proficiency, and appreciation of achievements in research and practical technology.</p>
        </div>
        <div class="cert-grid">
            <?php foreach($certificates as $cert): $path = str_replace('../', '', $cert['file_path']); ?>
            <div class="cert-card" onclick="openLightbox('<?= htmlspecialchars($path) ?>', '<?= htmlspecialchars(addslashes($cert['title'])) ?>', 'image')">
                <img src="<?= htmlspecialchars($path) ?>" class="cert-img" alt="Sertifikat Validasi" style="object-fit: cover; width: 100%; height: 200px;">
                <div class="cert-body">
                    <h4 style="font-size: 1.15rem; color: var(--bg-dark); margin-bottom: 8px; font-weight: 600;"><?= htmlspecialchars($cert['title']) ?></h4>
                    <p style="font-size: 0.95rem; color: var(--text-muted);"><?= htmlspecialchars(substr($cert['description'], 0, 80)) . '...' ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Footer -->
    <footer id="contact">
        <div class="footer-cta">
            <h2>Let's Connect and Collaborate!</h2>
            <p>Thank you for visiting! Whether you're interested in exploring new ideas, have a collaboration in mind, or are looking for innovative solutions in technology and design, I'm always open to connecting.</p>
            <div class="footer-buttons">
                <a href="mailto:<?= htmlspecialchars($settings['contact_email'] ?? 'verocana2706@gmail.com') ?>" class="btn btn-primary"><i class="fas fa-envelope me-2"></i> Send an Email</a>
                <a href="<?= htmlspecialchars($settings['contact_linkedin'] ?? '#') ?>" target="_blank" class="btn btn-outline" style="border-color: rgba(255,255,255,0.2); color: white;"><i class="fab fa-linkedin-in me-2"></i> Connect on LinkedIn</a>
                <a href="https://instagram.com/veveerca" target="_blank" class="btn btn-outline" style="border-color: rgba(255,255,255,0.2); color: white;"><i class="fab fa-instagram me-2"></i> Say Hello on Instagram</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> Verocana Nanda. Portofolio. <a href="admin/login.php" style="color: rgba(255,255,255,0.1);"><i class="fas fa-fingerprint ms-2"></i></a></p>
        </div>
    </footer>

    <!-- Lightbox Modal -->
    <div class="lightbox" id="lightbox">
        <div class="lightbox-content">
            <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
            <div id="lightbox-media-container"></div>
            <div class="lightbox-caption" id="lightbox-caption"></div>
        </div>
    </div>

    <!-- Script for Lightbox, Sticky Nav, and Dropdown -->
    <script>
        // Dropdown toggle for mobile/click functionality
        const dropdownToggles = document.querySelectorAll('.dropdown > a');
        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                const menu = this.nextElementSibling;
                if(menu.style.opacity === '1') {
                    menu.style.opacity = '0';
                    menu.style.visibility = 'hidden';
                    menu.style.transform = 'translateY(10px)';
                } else {
                    menu.style.opacity = '1';
                    menu.style.visibility = 'visible';
                    menu.style.transform = 'translateY(0)';
                }
            });
        });

        // Hide dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.style.opacity = '0';
                    menu.style.visibility = 'hidden';
                    menu.style.transform = 'translateY(10px)';
                });
            }
        });

        // Sticky Glass Navbar scroll effect shadow
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('nav');
            if(window.scrollY > 50) {
                nav.style.boxShadow = '0 10px 25px rgba(0,34,59,0.08)';
            } else {
                nav.style.boxShadow = '0 4px 10px rgba(0,34,59,0.05)';
            }
        });

        // Smooth Scrolling for all Hash Links + Close Dropdown
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const targetId = this.getAttribute('href').substring(1);
                if (!targetId) return; // Ignore just '#'
                
                const targetEl = document.getElementById(targetId);
                if (targetEl) {
                    e.preventDefault();
                    
                    // Smooth scroll using modern API, compatible with scroll-snap
                    targetEl.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    
                    // Hide any open dropdown menus so they don't block the view
                    document.querySelectorAll('.dropdown-menu').forEach(menu => {
                        menu.style.opacity = '0';
                        menu.style.visibility = 'hidden';
                        menu.style.transform = 'translateY(10px)';
                    });
                }
            });
        });

        // Lightbox Logic
        const lightbox = document.getElementById('lightbox');
        const mediaContainer = document.getElementById('lightbox-media-container');
        const caption = document.getElementById('lightbox-caption');

        function openLightbox(src, desc, type) {
            mediaContainer.innerHTML = '';
            if(type === 'video') {
                const vid = document.createElement('video');
                vid.src = src;
                vid.controls = true;
                vid.autoplay = true;
                mediaContainer.appendChild(vid);
            } else {
                const img = document.createElement('img');
                img.src = src;
                mediaContainer.appendChild(img);
            }
            caption.innerText = desc;
            lightbox.classList.add('active');
            document.body.style.overflow = 'hidden'; 
        }

        function closeLightbox() {
            lightbox.classList.remove('active');
            setTimeout(() => {
                mediaContainer.innerHTML = '';
            }, 300); // Wait for transition
            document.body.style.overflow = 'auto';
        }

        lightbox.addEventListener('click', (e) => {
            if(e.target === lightbox) closeLightbox();
        });
    </script>
</body>
</html>