<?php
require 'header.php';

$uploadDir = '../uploads/about/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action == 'update_text') {
            $stmt = $pdo->prepare("UPDATE portfolio_settings SET value_text = ? WHERE key_name = ?");
            $stmt->execute([$_POST['about_desc1'], 'about_desc1']);
            $stmt->execute([$_POST['about_desc2'], 'about_desc2']);
            echo "<div class='alert alert-success rounded-pill'><i class='bi bi-check-circle me-2'></i> About text updated.</div>";
        }
        elseif ($action == 'add_hashtag') {
            $tag = trim($_POST['hashtag']);
            // remove # if they typed it
            $tag = ltrim($tag, '#');
            if ($tag) {
                $stmt = $pdo->prepare("INSERT INTO about_hashtags (hashtag) VALUES (?)");
                $stmt->execute([$tag]);
                echo "<div class='alert alert-success rounded-pill'><i class='bi bi-check-circle me-2'></i> Hashtag added.</div>";
            }
        }
        elseif ($action == 'upload_media') {
            if (isset($_FILES['about_media']) && $_FILES['about_media']['error'] === UPLOAD_ERR_OK) {
                $tmpName = $_FILES['about_media']['tmp_name'];
                $fileName = time() . '_' . basename($_FILES['about_media']['name']);
                $targetFile = $uploadDir . $fileName;
                
                $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
                $type = in_array($fileType, ['mp4', 'webm', 'ogg']) ? 'video' : 'image';
                
                if (move_uploaded_file($tmpName, $targetFile)) {
                    $ins = $pdo->prepare("INSERT INTO about_media (file_path, type) VALUES (?, ?)");
                    $ins->execute([$targetFile, $type]);
                    echo "<div class='alert alert-success rounded-pill'><i class='bi bi-check-circle me-2'></i> Asset added to gallery.</div>";
                }
            }
        }
    }
}

if (isset($_GET['delete_hashtag'])) {
    $id = (int)$_GET['delete_hashtag'];
    $pdo->prepare("DELETE FROM about_hashtags WHERE id = ?")->execute([$id]);
    header("Location: about.php?deleted_hashtag=1");
    exit;
}
if (isset($_GET['delete_media'])) {
    $id = (int)$_GET['delete_media'];
    $media = $pdo->prepare("SELECT file_path FROM about_media WHERE id = ?");
    $media->execute([$id]);
    $row = $media->fetch();
    if ($row) {
        if (file_exists($row['file_path'])) @unlink($row['file_path']);
        $pdo->prepare("DELETE FROM about_media WHERE id = ?")->execute([$id]);
        header("Location: about.php?deleted_media=1");
        exit;
    }
}

if (isset($_GET['deleted_hashtag'])) {
    echo "<div class='alert alert-success rounded-pill'><i class='bi bi-check-circle me-2'></i> Hashtag deleted.</div>";
}
if (isset($_GET['deleted_media'])) {
    echo "<div class='alert alert-success rounded-pill'><i class='bi bi-check-circle me-2'></i> Media deleted.</div>";
}

$settings = [];
$stmt = $pdo->query("SELECT * FROM portfolio_settings WHERE key_name IN ('about_desc1', 'about_desc2')");
while($row = $stmt->fetch()) {
    $settings[$row['key_name']] = $row['value_text'];
}
$hashtags = $pdo->query("SELECT * FROM about_hashtags ORDER BY id ASC")->fetchAll();
$medias = $pdo->query("SELECT * FROM about_media ORDER BY id DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">About Details</h3>
        <p class="text-muted mb-0">Biography, Skills, and Social Highlights</p>
    </div>
</div>

<div class="row g-4">
    <!-- Biography & Hashtags -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100 mb-4">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                <h5 class="fw-bold mb-0">Biography Content</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <input type="hidden" name="action" value="update_text">
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Paragraph 1 (Intro)</label>
                        <textarea name="about_desc1" class="form-control bg-light" rows="4" required><?= htmlspecialchars($settings['about_desc1'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Paragraph 2 (Vision/Skills)</label>
                        <textarea name="about_desc2" class="form-control bg-light" rows="4" required><?= htmlspecialchars($settings['about_desc2'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">Save Text</button>
                </form>
                
                <hr class="my-5 border-dashed">
                
                <h6 class="fw-bold mb-3">Hashtags / Skills</h6>
                <form method="POST" class="d-flex gap-2 mb-3">
                    <input type="hidden" name="action" value="add_hashtag">
                    <input type="text" name="hashtag" class="form-control bg-light w-50" placeholder="e.g. Leadership" required>
                    <button type="submit" class="btn btn-dark rounded-pill px-3 shadow-sm">Add Tag</button>
                </form>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($hashtags as $tag): ?>
                        <span class="badge rounded-pill d-flex align-items-center bg-light text-dark shadow-sm px-3 py-2 border">
                            #<?= htmlspecialchars($tag['hashtag']) ?>
                            <a href="?delete_hashtag=<?= $tag['id'] ?>" class="text-danger ms-2 text-decoration-none"><i class="bi bi-x-circle-fill"></i></a>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Gallery -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                <h5 class="fw-bold mb-0">"Beyond The Resume" Visual Grid</h5>
            </div>
            <div class="card-body p-4">
                <div class="bg-light p-3 rounded-4 mb-4">
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="upload_media">
                        <label class="form-label fw-semibold">Upload Photo/Video</label>
                        <div class="d-flex gap-2">
                            <input type="file" name="about_media" class="form-control bg-white" accept="image/*,video/mp4" required>
                            <button type="submit" class="btn btn-primary rounded-pill px-3"><i class="bi bi-cloud-arrow-up"></i></button>
                        </div>
                    </form>
                </div>
                
                <div class="row g-3">
                    <?php foreach ($medias as $media): ?>
                        <div class="col-4">
                            <div class="position-relative bg-light rounded-4 overflow-hidden shadow-sm aspect-square" style="aspect-ratio: 1;">
                                <?php if ($media['type'] == 'video'): ?>
                                    <video src="<?= htmlspecialchars($media['file_path']) ?>" class="w-100 h-100 object-fit-cover" controls></video>
                                <?php else: ?>
                                    <img src="<?= htmlspecialchars($media['file_path']) ?>" class="w-100 h-100 object-fit-cover" alt="Gallery item">
                                <?php endif; ?>
                                <a href="?delete_media=<?= $media['id'] ?>" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 rounded-circle p-1 d-flex align-items-center justify-content-center" style="width:25px; height:25px;"><i class="bi bi-trash fs-6"></i></a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if(empty($medias)): ?>
                        <div class="col-12 py-5 text-center text-muted">No visual assets available. Upload some images for your asymmetric Instagram-style feed.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
