<?php
require 'header.php';

$uploadDir = '../uploads/projects/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
// Default categories requested by user
$categories = ['Bawaslu', 'Google Student Ambassador', 'Tiolpisan', 'Campus Projects'];
$proj = ['title'=>'', 'category'=>'Campus Projects', 'period'=>'', 'description'=>'', 'order_idx'=>'0'];

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    $proj = $stmt->fetch() ?: $proj;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['save_proj'])) {
        $title = $_POST['title'];
        $category = $_POST['category'];
        $period = $_POST['period'];
        $desc = $_POST['description'];
        $order = (int)$_POST['order_idx'];
        
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE projects SET title=?, category=?, period=?, description=?, order_idx=? WHERE id=?");
            $stmt->execute([$title, $category, $period, $desc, $order, $id]);
            echo "<div class='alert alert-success rounded-pill'><i class='bi bi-check-circle me-2'></i> Project updated.</div>";
            $proj['title'] = $title; $proj['category'] = $category; $proj['period'] = $period; $proj['description'] = $desc; $proj['order_idx'] = $order;
        } else {
            $stmt = $pdo->prepare("INSERT INTO projects (title, category, period, description, order_idx) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$title, $category, $period, $desc, $order]);
            $id = $pdo->lastInsertId();
            header("Location: project_edit.php?id=$id&saved=1");
            exit;
        }
    }
    
    if (isset($_POST['upload_media']) && $id > 0) {
        if (isset($_FILES['proj_media']) && $_FILES['proj_media']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['proj_media']['tmp_name'];
            $fileName = time() . '_' . basename($_FILES['proj_media']['name']);
            $targetFile = $uploadDir . $fileName;
            
            $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
            $type = in_array($fileType, ['mp4', 'webm', 'ogg']) ? 'video' : 'image';
            
            if (move_uploaded_file($tmpName, $targetFile)) {
                $ins = $pdo->prepare("INSERT INTO project_media (project_id, file_path, type) VALUES (?, ?, ?)");
                $ins->execute([$id, $targetFile, $type]);
                echo "<div class='alert alert-success rounded-pill'><i class='bi bi-check-circle me-2'></i> Media uploaded.</div>";
            }
        }
    }
}

if (isset($_GET['saved'])) {
    echo "<div class='alert alert-success rounded-pill'><i class='bi bi-check-circle me-2'></i> Project created! You can now upload media.</div>";
}

if (isset($_GET['delete_media'])) {
    $mediaId = (int)$_GET['delete_media'];
    $stmt = $pdo->prepare("SELECT file_path FROM project_media WHERE id = ? AND project_id = ?");
    $stmt->execute([$mediaId, $id]);
    $row = $stmt->fetch();
    if ($row) {
        if(file_exists($row['file_path'])) @unlink($row['file_path']);
        $pdo->prepare("DELETE FROM project_media WHERE id = ?")->execute([$mediaId]);
        header("Location: project_edit.php?id=$id&deleted=1");
        exit;
    }
}

if (isset($_GET['deleted'])) {
    echo "<div class='alert alert-success rounded-pill'><i class='bi bi-check-circle me-2'></i> Media deleted successfully.</div>";
}

$medias = [];
if ($id > 0) {
    $mStmt = $pdo->prepare("SELECT * FROM project_media WHERE project_id = ? ORDER BY id DESC");
    $mStmt->execute([$id]);
    $medias = $mStmt->fetchAll();
}
?>

<div class="mb-4">
    <a href="projects.php" class="text-decoration-none text-muted fw-medium"><i class="bi bi-arrow-left me-1"></i> Back to Portfolios</a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                <h5 class="fw-bold mb-0"><?= $id ? 'Edit' : 'Add' ?> Portfolio Workspace</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Project Title</label>
                        <input type="text" name="title" class="form-control form-control-lg bg-light" value="<?= htmlspecialchars($proj['title']) ?>" required placeholder="E.g. Digital PR Strategy">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Category</label>
                        <select name="category" class="form-select form-select-lg bg-light" required>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?= $cat ?>" <?= ($proj['category'] == $cat) ? 'selected' : '' ?>><?= $cat ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Period (E.g. Mar 2024 - Present)</label>
                        <input type="text" name="period" class="form-control form-control-lg bg-light" value="<?= htmlspecialchars($proj['period']) ?>" required placeholder="E.g. Mar 2024 - Present">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Description / Case Study</label>
                        <textarea name="description" class="form-control bg-light" rows="6" required placeholder="Detail your impact and strategy here..."><?= htmlspecialchars($proj['description']) ?></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Order Priority</label>
                        <input type="number" name="order_idx" class="form-control bg-light w-50" value="<?= htmlspecialchars($proj['order_idx']) ?>">
                        <small class="text-muted">Lower numbers show first inside the category.</small>
                    </div>
                    
                    <button type="submit" name="save_proj" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
    
    <?php if ($id > 0): ?>
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                <h5 class="fw-bold mb-0">Visual Assets</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data" class="mb-4 bg-light p-3 rounded-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Upload Photo/Video</label>
                        <div class="d-flex flex-column gap-2">
                            <input type="file" name="proj_media" class="form-control bg-white" accept="image/*,video/mp4" required>
                            <button type="submit" name="upload_media" class="btn btn-dark rounded-pill"><i class="bi bi-cloud-arrow-up me-2"></i> Upload to Cloud</button>
                        </div>
                    </div>
                </form>
                
                <h6 class="fw-semibold mb-3">Asset Library</h6>
                <div class="row g-3">
                    <?php foreach ($medias as $media): ?>
                        <div class="col-6">
                            <div class="position-relative bg-light rounded-4 overflow-hidden shadow-sm" style="aspect-ratio: 1;">
                                <?php if ($media['type'] == 'video'): ?>
                                    <video src="<?= htmlspecialchars($media['file_path']) ?>" class="w-100 h-100 object-fit-cover" controls></video>
                                <?php else: ?>
                                    <img src="<?= htmlspecialchars($media['file_path']) ?>" class="w-100 h-100 object-fit-cover" alt="Media Asset">
                                <?php endif; ?>
                                <a href="?id=<?= $id ?>&delete_media=<?= $media['id'] ?>" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 rounded-circle" style="width: 30px; height: 30px; padding: 2px;"><i class="bi bi-trash"></i></a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if(empty($medias)) echo "<div class='text-center py-5 text-muted'><i class='bi bi-images fs-1 d-block mb-2'></i> No visual assets attached.</div>"; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require 'footer.php'; ?>
