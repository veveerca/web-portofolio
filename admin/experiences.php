<?php
require 'header.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM experiences WHERE id = ?")->execute([$id]);
    echo "<div class='alert alert-success rounded-pill'><i class='bi bi-check-circle me-2'></i> Experience deleted successfully.</div>";
}

$experiences = $pdo->query("SELECT * FROM experiences ORDER BY order_idx ASC, id DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Kegiatan & Portofolio</h3>
        <p class="text-muted mb-0">Kelola riwayat organisasi dan hasil project Anda</p>
    </div>
    <a href="experience_edit.php" class="btn btn-primary rounded-pill px-4 shadow-sm"><i class="bi bi-plus-lg me-2"></i> Tambah Kegiatan Baru</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Jabatan / Organisasi (Judul)</th>
                        <th>Peran / Kategori</th>
                        <th>Periode</th>
                        <th width="150" class="text-center pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($experiences as $exp): ?>
                    <tr>
                        <td class="ps-4">
                            <strong class="text-dark d-block"><?= htmlspecialchars($exp['title']) ?></strong>
                            <small class="text-muted text-truncate d-inline-block" style="max-width:300px;"><?= htmlspecialchars($exp['description']) ?></small>
                        </td>
                        <td><span class="badge-accent"><?= htmlspecialchars($exp['role']) ?></span></td>
                        <td class="text-muted"><?= htmlspecialchars($exp['period']) ?></td>
                        <td class="text-center pe-4 table-action-icons">
                            <a href="experience_edit.php?id=<?= $exp['id'] ?>" title="Edit/Gallery" class="btn btn-sm btn-light rounded-circle p-2 mx-1"><i class="bi bi-pencil-square"></i></a>
                            <a href="?delete=<?= $exp['id'] ?>" onclick="return confirm('Delete this experience entirely?');" class="btn btn-sm btn-light text-danger rounded-circle p-2 mx-1" title="Delete"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($experiences)): ?>
                    <tr><td colspan="4" class="text-center py-5 text-muted"><i class="bi bi-lightning-charge fs-1 d-block mb-3"></i> No experiences listed.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
