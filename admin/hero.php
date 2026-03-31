<?php
require 'header.php';

// Create upload dir if doesn't exist
$uploadDir = '../uploads/hero/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $updates = [
        'hero_title' => $_POST['hero_title'],
        'hero_subtitle' => $_POST['hero_subtitle'],
        'hero_desc' => $_POST['hero_desc']
    ];
    
    $stmt = $pdo->prepare("UPDATE portfolio_settings SET value_text = ? WHERE key_name = ?");
    foreach($updates as $key => $val) {
        $stmt->execute([$val, $key]);
    }
    
    if (isset($_FILES['hero_media']) && $_FILES['hero_media']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['hero_media']['tmp_name'];
        $fileName = time() . '_' . basename($_FILES['hero_media']['name']);
        $targetFile = $uploadDir . $fileName;
        
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $type = in_array($fileType, ['mp4', 'webm', 'ogg']) ? 'video' : 'image';
        
        if (move_uploaded_file($tmpName, $targetFile)) {
            $pdo->query("TRUNCATE TABLE hero_media");
            $ins = $pdo->prepare("INSERT INTO hero_media (file_path, type) VALUES (?, ?)");
            $ins->execute([$targetFile, $type]);
        }
    }
    
    echo "<div class='alert alert-success rounded-pill'><i class='bi bi-check-circle me-2'></i> Hero section updated successfully!</div>";
}

$settings = [];
$stmt = $pdo->query("SELECT * FROM portfolio_settings");
while($row = $stmt->fetch()) {
    $settings[$row['key_name']] = $row['value_text'];
}
$heroMedia = $pdo->query("SELECT * FROM hero_media ORDER BY id DESC LIMIT 1")->fetch();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Hero Section</h3>
        <p class="text-muted mb-0">Customize your first impression</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                <h5 class="fw-bold mb-0">Write Your Story</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Headline / Name</label>
                        <input type="text" name="hero_title" class="form-control form-control-lg bg-light" value="<?= htmlspecialchars($settings['hero_title'] ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Subtitle / Profession</label>
                        <input type="text" name="hero_subtitle" class="form-control form-control-lg bg-light" value="<?= htmlspecialchars($settings['hero_subtitle'] ?? '') ?>" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Hook / Description</label>
                        <textarea name="hero_desc" class="form-control bg-light" rows="5" required><?= htmlspecialchars($settings['hero_desc'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="mb-5">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Profile Visual (Optional)</label>
                        <input type="file" name="hero_media" class="form-control bg-light" accept="image/*,video/mp4">
                        <small class="text-muted">Leave empty to keep the current media.</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm">Save Preferences</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(to right bottom, #ffffff, #f1f5f9);">
            <div class="card-body p-4 text-center d-flex flex-column align-items-center justify-content-center">
                <h5 class="fw-bold mb-4 opacity-75">Live Preview</h5>
                
                <?php if ($heroMedia): ?>
                    <div class="position-relative shadow-lg rounded-4 overflow-hidden" style="max-width: 300px; aspect-ratio: 3/4; border: 8px solid white;">
                    <?php if ($heroMedia['type'] == 'video'): ?>
                        <video src="<?= htmlspecialchars(str_replace('../', '../', $heroMedia['file_path'])) ?>" class="w-100 h-100 object-fit-cover" autoplay muted loop playsinline></video>
                    <?php else: ?>
                        <img src="<?= htmlspecialchars(str_replace('../', '../', $heroMedia['file_path'])) ?>" class="w-100 h-100 object-fit-cover" alt="Hero Media">
                    <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="bg-light rounded-4 w-100 h-100 d-flex align-items-center justify-content-center text-muted border border-dashed" style="min-height: 300px;">
                        <i class="bi bi-person-bounding-box fs-1"></i>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
