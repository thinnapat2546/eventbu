<?php
require __DIR__ . '/bootstrap.php';
App\Core\Permission::require('equipment.restore');
$id = (int)($_GET['id'] ?? 0);
$pdo->prepare('UPDATE equipment SET deleted_at=NULL, updated_at=NOW() WHERE id=?')->execute([$id]);
(new App\Services\AuditLogger($pdo))->log('restore', 'equipment', $id);
redirect('equipment.php?trashed=with');
