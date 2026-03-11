<?php
require __DIR__ . '/bootstrap.php';
App\Core\Permission::require('users.toggle');
$id = (int)($_GET['id'] ?? 0);
$pdo->prepare('UPDATE users SET is_active = IF(is_active=1,0,1), updated_at = NOW() WHERE id = ?')->execute([$id]);
(new App\Services\AuditLogger($pdo))->log('toggle_active', 'user', $id);
redirect('users.php');
