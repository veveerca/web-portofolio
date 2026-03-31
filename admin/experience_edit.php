<?php
require 'header.php';

$uploadDir = '../uploads/experiences/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$exp = ['title'=>'', 'role'=>'', 'period'=>'', 'description'=>'', 'order_idx'=>'0'];

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM experiences WHERE id = ?");
    $stmt->execute([$id]);
    $exp = $stmt->fetch() ?: $exp;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['save_exp'])) {
        $title = $_POST['title'];
        $role = $_POST['role'];
        $period = $_POST['period'];
        $desc = $_POST['description'];
        $order = (int)$_POST['order_idx'];
        
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE experiences SET title=?, role=?, period=?, description=?, order_idx=? WHERE id=?");
            $stmt->execute([$title, $role, $period, $desc, $order, $id]);
            echo "<div class='alert alert-success'>Experience updated.</div>";
        } else {
            $stmt = $pdo->prepare("INSERT INTO experiences (title, role, period, description, order_idx) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$title, $role, $period, $desc, $order]);
            $id = $pdo->lastInsertId();
            // Redirect to edit mode to allow media uploads
            header("Location: experience_edit.php?id=$id&saved=1");
            exit;
        }
    }
    
    if (isset($_POST['upload_media']) && $id > 0) {
        if (isset($_FILES['exp_media']) && $_FILES['exp_media']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['exp_media']['tmp_name'];
            $fileName = time() . '_' . basename($_FILES['exp_media']['name']);
            $targetFile = $uploadDir . $fileName;
            
            $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
            $type = in_array($fileType, ['mp4', 'webm', 'ogg']) ? 'video' : 'image';
            
            if (move_uploaded_file($tmpName, $targetFile)) {
                $ins = $pdo->prepare("INSERT INTO experience_media (experience_id, file_path, type) VALUES (?, ?, ?)");
                $ins->execute([$id, $targetFile, $type]);
                echo "<div class='alert alert-success'>Media uploaded.</div>";
            }
        }
    }
}

if (isset($_GET['saved'])) {
    echo "<div class='alert alert-success'>Experience created! You can now upload media.</div>";
}

if (isset($_GET['delete_media'])) {
    $mediaId = (int)$_GET['delete_media'];
    $stmt = $pdo->prepare("SELECT file_path FROM experience_media WHERE id = ? AND experience_id = ?");
    $stmt->execute([$mediaId, $id]);
    $row = $stmt->fetch();
    if ($row) {
        if(file_exists($row['file_path'])) @unlink($row['file_path']);
        $pdo->prepare("DELETE FROM experience_media WHERE id = ?")->execute([$mediaId]);
        header("Location: experience_edit.php?id=$id&deleted=1");
        exit;
    }
}

if (isset($_GET['deleted'])) {
    echo "<div class='alert alert-success rounded-pill'><i class='bi bi-check-circle me-2'></i> Media deleted successfully.</div>";
}

$medias = [];
if ($id > 0) {
    $mStmt = $pdo->prepare("SELECT * FROM experience_media WHERE experience_id = ? ORDER BY id DESC");
    $mStmt->execute([$id]);
    $medias = $mStmt->fetchAll();
}
?>

<div class="mb-3">
    <a href="experiences.php" class="btn btn-secondary">&larr; Kembali ke Daftar Kegiatan</a>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header"><?= $id ? 'Edit' : 'Tambah' ?> Kegiatan</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>Jabatan / Organisasi (Judul)</label>
                        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($exp['title']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Peran / Kategori</label>
                        <input type="text" name="role" class="form-control" value="<?= htmlspecialchars($exp['role']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Periode</label>
                        <input type="text" name="period" class="form-control" value="<?= htmlspecialchars($exp['period']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi Kegiatan / Hasil Project</label>
                        <textarea name="description" class="form-control" rows="5" required><?= htmlspecialchars($exp['description']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Order (Urutan Penampilan)</label>
                        <input type="number" name="order_idx" class="form-control" value="<?= htmlspecialchars($exp['order_idx']) ?>">
                    </div>
                    <button type="submit" name="save_exp" class="btn btn-primary">Simpan Kegiatan</button>
                </form>
            </div>
        </div>
    </div>
    
    <?php if ($id > 0): ?>
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">Media Gallery</div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data" class="mb-4">
                    <div class="mb-3">
                        <label>Upload Photo/Video</label>
                        <div class="d-flex">
                            <input type="file" name="exp_media" class="form-control me-2" accept="image/*,video/mp4" required>
                            <button type="submit" name="upload_media" class="btn btn-success">Upload</button>
                        </div>
                    </div>
                </form>
                
                <div class="row">
                    <?php foreach ($medias as $media): ?>
                        <div class="col-6 mb-3">
                            <div class="position-relative border p-1 rounded bg-light">
                                <?php if ($media['type'] == 'video'): ?>
                                    <video src="<?= htmlspecialchars($media['file_path']) ?>" class="img-fluid" controls></video>
                                <?php else: ?>
                                    <img src="<?= htmlspecialchars($media['file_path']) ?>" class="img-fluid" alt="Media">
                                <?php endif; ?>
                                <a href="?id=<?= $id ?>&delete_media=<?= $media['id'] ?>" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1"><i class="bi bi-trash"></i></a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if(empty($medias)) echo "<p class='text-muted'>No media uploaded yet.</p>"; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require 'footer.php'; ?>
