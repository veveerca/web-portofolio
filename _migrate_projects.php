<?php
require 'db.php';

echo "Starting migration...\n";

try {
    $pdo->beginTransaction();

    $projects = $pdo->query("SELECT * FROM projects")->fetchAll();
    
    $migratedCount = 0;
    foreach ($projects as $p) {
        // Insert into experiences
        // Category becomes role, period takes priority over completion_date
        $period = !empty($p['period']) ? $p['period'] : ($p['completion_date'] ?? '');
        
        $stmt = $pdo->prepare("INSERT INTO experiences (title, role, period, description, order_idx) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $p['title'],
            $p['category'], 
            $period,
            $p['description'],
            $p['order_idx']
        ]);
        
        $new_exp_id = $pdo->lastInsertId();
        
        // Fetch and migrate media
        $mediaStmt = $pdo->prepare("SELECT * FROM project_media WHERE project_id = ?");
        $mediaStmt->execute([$p['id']]);
        $medias = $mediaStmt->fetchAll();
        
        foreach ($medias as $m) {
            $mInsert = $pdo->prepare("INSERT INTO experience_media (experience_id, file_path, type) VALUES (?, ?, ?)");
            $mInsert->execute([$new_exp_id, $m['file_path'], $m['type']]);
        }
        $migratedCount++;
    }

    $pdo->commit();
    echo "Migration complete! Successfully migrated $migratedCount projects.\n";
} catch (Exception $e) {
    $pdo->rollBack();
    echo "Migration failed: " . $e->getMessage() . "\n";
}
?>
