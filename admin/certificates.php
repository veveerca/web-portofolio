<?php
require 'header.php';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // delete file if exists
    $stmt = $pdo->prepare("SELECT file_path FROM certificates WHERE id = ?");
    $stmt->execute([$id]);
    $cert = $stmt->fetch();
    if ($cert && $cert['file_path'] && file_exists($cert['file_path'])) @unlink($cert['file_path']);
    
    $pdo->prepare("DELETE FROM certificates WHERE id = ?")->execute([$id]);
    header("Location: certificates.php?deleted=1");
    exit;
}

if (isset($_GET['deleted'])) {
    echo "<div class='alert alert-success rounded-pill'><i class='bi bi-check-circle me-2'></i> Certificate deleted successfully.</div>";
}

$certificates = $pdo->query("SELECT * FROM certificates ORDER BY order_idx ASC, id DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Certifications & Awards</h3>
        <p class="text-muted mb-0">Manage validated social proofs</p>
    </div>
    <a href="certificate_edit.php" class="btn btn-primary rounded-pill px-4 shadow-sm"><i class="bi bi-plus-lg me-2"></i> Add New</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Preview</th>
                        <th>Award / Certificate Title</th>
                        <th>Description</th>
                        <th width="150" class="text-center pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($certificates as $cert): ?>
                    <tr>
                        <td class="ps-4">
                            <img src="<?= htmlspecialchars($cert['file_path']) ?>" class="rounded shadow-sm" style="width: 60px; height: 40px; object-fit: cover;">
                        </td>
                        <td><strong class="text-dark"><?= htmlspecialchars($cert['title']) ?></strong></td>
                        <td class="text-muted"><?= htmlspecialchars(substr($cert['description'], 0, 50)) . '...' ?></td>
                        <td class="text-center pe-4 table-action-icons">
                            <a href="certificate_edit.php?id=<?= $cert['id'] ?>" title="Edit" class="btn btn-sm btn-light rounded-circle p-2 mx-1"><i class="bi bi-pencil-square"></i></a>
                            <a href="?delete=<?= $cert['id'] ?>" class="btn btn-sm btn-light text-danger rounded-circle p-2 mx-1" title="Delete"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($certificates)): ?>
                    <tr><td colspan="4" class="text-center py-5 text-muted"><i class="bi bi-award fs-1 d-block mb-2"></i> No certificates found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
