<?php
require 'header.php';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM projects WHERE id = ?")->execute([$id]);
    echo "<div class='alert alert-success rounded-pill'><i class='bi bi-check-circle me-2'></i> Project deleted successfully.</div>";
}

$projects = $pdo->query("SELECT * FROM projects ORDER BY category ASC, order_idx ASC, id DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Portfolios</h3>
        <p class="text-muted mb-0">Manage all your grouped portfolio segments</p>
    </div>
    <a href="project_edit.php" class="btn btn-primary rounded-pill px-4 shadow-sm"><i class="bi bi-plus-lg me-2"></i> Add New</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Project Title</th>
                        <th>Category</th>
                        <th>Preview</th>
                        <th width="150" class="text-center pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projects as $proj): ?>
                    <tr>
                        <td class="ps-4"><strong class="text-dark"><?= htmlspecialchars($proj['title']) ?></strong></td>
                        <td><span class="badge-accent"><?= htmlspecialchars($proj['category'] ?? 'Campus Projects') ?></span></td>
                        <td class="text-muted"><?= htmlspecialchars(substr($proj['description'], 0, 50)) . '...' ?></td>
                        <td class="text-center pe-4 table-action-icons">
                            <a href="project_edit.php?id=<?= $proj['id'] ?>" title="Edit/Gallery" class="btn btn-sm btn-light rounded-circle p-2 mx-1"><i class="bi bi-pencil-square"></i></a>
                            <a href="?delete=<?= $proj['id'] ?>" onclick="return confirm('Delete this project?');" class="btn btn-sm btn-light text-danger rounded-circle p-2 mx-1" title="Delete"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($projects)): ?>
                    <tr><td colspan="4" class="text-center py-5 text-muted"><i class="bi bi-folder-x fs-1 d-block mb-2"></i> No portfolios found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
