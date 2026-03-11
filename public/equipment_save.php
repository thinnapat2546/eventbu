<?php
require __DIR__ . '/bootstrap.php';
App\Core\Permission::require('equipment.create');
$imagePath = null;
if (!empty($_FILES['image']['tmp_name'])) {
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION) ?: 'jpg';
    $name = uniqid('eq_', true) . '.' . strtolower($ext);
    $target = __DIR__ . '/assets/uploads/equipment/' . $name;
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) $imagePath = 'assets/uploads/equipment/' . $name;
}
$code = trim($_POST['code'] ?? '');
$stmt = $pdo->prepare('INSERT INTO equipment (code,name,category,unit,total_qty,available_qty,location_name,image_path,barcode_value,is_active,created_at) VALUES (?,?,?,?,?,?,?,?,?,1,NOW())');
$stmt->execute([$code, trim($_POST['name'] ?? ''), trim($_POST['category'] ?? ''), trim($_POST['unit'] ?? ''), (int)($_POST['total_qty'] ?? 0), (int)($_POST['available_qty'] ?? 0), trim($_POST['location_name'] ?? ''), $imagePath, $code]);
(new App\Services\AuditLogger($pdo))->log('create', 'equipment', (int)$pdo->lastInsertId(), ['code' => $code]);
redirect('equipment.php');
