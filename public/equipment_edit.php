<?php
require __DIR__ . '/bootstrap.php';
App\Core\Permission::require('equipment.edit');
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM equipment WHERE id = ?');
$stmt->execute([$id]);
$item = $stmt->fetch();
if (!$item) die('ไม่พบอุปกรณ์');
?><!doctype html><html lang="th"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e(page_title('Edit Equipment')) ?></title><link rel="stylesheet" href="assets/css/style.css"></head><body><?php include __DIR__ . '/partials/nav.php'; ?><main class="main"><section class="card"><h1>แก้ไขอุปกรณ์</h1><form class="grid-form" method="post" action="equipment_update.php" enctype="multipart/form-data"><input type="hidden" name="id" value="<?= (int)$item['id'] ?>"><input name="code" value="<?= e($item['code']) ?>" required><input name="name" value="<?= e($item['name']) ?>" required><input name="category" value="<?= e($item['category']) ?>" required><input name="unit" value="<?= e($item['unit']) ?>" required><input name="total_qty" type="number" min="0" value="<?= (int)$item['total_qty'] ?>" required><input name="available_qty" type="number" min="0" value="<?= (int)$item['available_qty'] ?>" required><input name="location_name" value="<?= e($item['location_name']) ?>" placeholder="ที่เก็บ"><input name="image" type="file" accept="image/*"><button class="btn primary" type="submit">บันทึก</button></form></section></main></div></body></html>
