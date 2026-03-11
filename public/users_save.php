<?php
require __DIR__ . '/bootstrap.php';
App\Core\Permission::require('users.create');
$stmt = $pdo->prepare('INSERT INTO users (name,email,password_hash,role,faculty,major,is_active,created_at) VALUES (?,?,?,?,?,?,1,NOW())');
$stmt->execute([
    trim($_POST['name'] ?? ''),
    trim($_POST['email'] ?? ''),
    password_hash((string)($_POST['password'] ?? ''), PASSWORD_DEFAULT),
    trim($_POST['role'] ?? 'borrower'),
    trim($_POST['faculty'] ?? ''),
    trim($_POST['major'] ?? ''),
]);
(new App\Services\AuditLogger($pdo))->log('create', 'user', (int)$pdo->lastInsertId(), ['email' => $_POST['email'] ?? '']);
redirect('users.php');
