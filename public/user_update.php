<?php
require __DIR__ . '/bootstrap.php';
App\Core\Permission::require('users.edit');
$id = (int)($_POST['id'] ?? 0);
$stmt = $pdo->prepare('UPDATE users SET name=?, email=?, role=?, faculty=?, major=?, updated_at=NOW() WHERE id=?');
$stmt->execute([trim($_POST['name'] ?? ''), trim($_POST['email'] ?? ''), trim($_POST['role'] ?? 'borrower'), trim($_POST['faculty'] ?? ''), trim($_POST['major'] ?? ''), $id]);
(new App\Services\AuditLogger($pdo))->log('update', 'user', $id, ['email' => $_POST['email'] ?? '']);
redirect('users.php');
