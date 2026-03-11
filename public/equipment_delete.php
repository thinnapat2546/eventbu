<?php
require __DIR__ . '/bootstrap.php';
App\Core\Permission::require('equipment.delete');
$id = (int)($_GET['id'] ?? 0);
$pdo->prepare('UPDATE equipment SET deleted_at=NOW(), updated_at=NOW() WHERE id=?')->execute([$id]);
(new App\Services\AuditLogger($pdo))->log('soft_delete', 'equipment', $id);
redirect('equipment.php');
