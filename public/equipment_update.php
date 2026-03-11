<?php
require __DIR__ . '/bootstrap.php';
App\Core\Permission::require('equipment.edit');
$id = (int)($_POST['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM equipment WHERE id = ?');
$stmt->execute([$id]);
$item = $stmt->fetch();
if (!$item) die('ไม่พบอุปกรณ์');
$imagePath = $item['image_path'];
if (!empty($_FILES['image']['tmp_name'])) {
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION) ?: 'jpg';
    $name = uniqid('eq_', true) . '.' . strtolower($ext);
    $target = __DIR__ . '/assets/uploads/equipment/' . $name;
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) $imagePath = 'assets/uploads/equipment/' . $name;
}
$pdo->prepare('UPDATE equipment SET code=?, name=?, category=?, unit=?, total_qty=?, available_qty=?, location_name=?, image_path=?, barcode_value=?, updated_at=NOW() WHERE id=?')
    ->execute([trim($_POST['code'] ?? ''), trim($_POST['name'] ?? ''), trim($_POST['category'] ?? ''), trim($_POST['unit'] ?? ''), (int)($_POST['total_qty'] ?? 0), (int)($_POST['available_qty'] ?? 0), trim($_POST['location_name'] ?? ''), $imagePath, trim($_POST['code'] ?? ''), $id]);
(new App\Services\AuditLogger($pdo))->log('update', 'equipment', $id, ['code' => $_POST['code'] ?? '']);
redirect('equipment.php');
