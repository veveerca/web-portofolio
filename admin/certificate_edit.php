<?php
require 'header.php';

$uploadDir = '../uploads/certificates/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$cert = ['title'=>'', 'description'=>'', 'file_path'=>'', 'order_idx'=>'0'];

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM certificates WHERE id = ?");
    $stmt->execute([$id]);
    $cert = $stmt->fetch() ?: $cert;
}

if (isset($_GET['delete_media']) && $id > 0) {
    if ($cert['file_path'] && file_exists($cert['file_path'])) {
        @unlink($cert['file_path']);
    }
    $pdo->prepare("UPDATE certificates SET file_path = '' WHERE id = ?")->execute([$id]);
    header("Location: certificate_edit.php?id=$id&deleted_media=1");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'] ?? '';
    $desc = $_POST['description'] ?? '';
    $order = isset($_POST['order_idx']) ? (int)$_POST['order_idx'] : 0;
    $filePath = $cert['file_path']; // Keep existing unless new uploaded
    
    // Check if new file uploaded
    if (isset($_FILES['cert_media']) && $_FILES['cert_media']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['cert_media']['tmp_name'];
        $fileName = time() . '_' . basename($_FILES['cert_media']['name']);
        $targetFile = $uploadDir . $fileName;
        
        if (move_uploaded_file($tmpName, $targetFile)) {
            // Delete old
            if ($filePath && file_exists($filePath)) unlink($filePath);
            $filePath = $targetFile;
        }
    }
    
    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE certificates SET title=?, description=?, file_path=?, order_idx=? WHERE id=?");
        $stmt->execute([$title, $desc, $filePath, $order, $id]);
        echo "<div class='alert alert-success rounded-pill'><i class='bi bi-check-circle me-2'></i> Certificate updated.</div>";
    } else {
        if (!$filePath) {
            echo "<div class='alert alert-danger rounded-pill'>Please upload an image for the certificate.</div>";
        } else {
            $stmt = $pdo->prepare("INSERT INTO certificates (title, description, file_path, order_idx) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $desc, $filePath, $order]);
            $id = $pdo->lastInsertId();
            header("Location: certificate_edit.php?id=$id&saved=1");
            exit;
        }
    }
    
    // Refresh
    if ($id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM certificates WHERE id = ?");
        $stmt->execute([$id]);
        $cert = $stmt->fetch();
    }
}

if (isset($_GET['saved'])) {
    echo "<div class='alert alert-success rounded-pill'><i class='bi bi-check-circle me-2'></i> Certificate created!</div>";
}
if (isset($_GET['deleted_media'])) {
    echo "<div class='alert alert-warning rounded-pill'><i class='bi bi-trash me-2'></i> Image removed.</div>";
}
?>

<div class="mb-4">
    <a href="certificates.php" class="text-decoration-none text-muted fw-medium"><i class="bi bi-arrow-left me-1"></i> Back to Certificates</a>
</div>

<div class="row g-4 justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                <h5 class="fw-bold mb-0"><?= $id ? 'Edit' : 'Add' ?> Certificate</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Certificate Title (e.g. EF SET English)</label>
                        <input type="text" name="title" class="form-control form-control-lg bg-light" value="<?= htmlspecialchars($cert['title']) ?>" required>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Description (Opsional)</label>
                        <textarea name="description" class="form-control bg-light" rows="4"><?= htmlspecialchars($cert['description']) ?></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Upload Image (Replaces current if chosen)</label>
                        <input type="file" name="cert_media" class="form-control bg-light" accept="image/*" <?= $id ? '' : 'required' ?>>
                        
                        <?php if ($cert['file_path']): ?>
                            <div class="mt-3">
                                <p class="small text-muted mb-2">Current Image:</p>
                                <div class="position-relative d-inline-block">
                                    <img src="<?= htmlspecialchars($cert['file_path']) ?>" class="img-thumbnail shadow-sm border-0 rounded-4" style="max-height: 200px;">
                                    <a href="?id=<?= $id ?>&delete_media=1" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 rounded-circle shadow" title="Remove Image"><i class="bi bi-x-lg"></i></a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label text-muted fw-semibold small text-uppercase">Order</label>
                        <input type="number" name="order_idx" class="form-control bg-light w-25" value="<?= htmlspecialchars($cert['order_idx']) ?>">
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm">Save Certificate</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
