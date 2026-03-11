<?php
require __DIR__ . '/bootstrap.php';
App\Core\Permission::require('equipment.view');

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;
$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');
$trashed = trim($_GET['trashed'] ?? '');

$where = [];
$params = [];
if ($search !== '') { $where[] = '(code LIKE :search OR name LIKE :search)'; $params['search'] = '%' . $search . '%'; }
if ($category !== '') { $where[] = 'category = :category'; $params['category'] = $category; }
if ($trashed === 'only') $where[] = 'deleted_at IS NOT NULL';
elseif ($trashed === 'with') {}
else $where[] = 'deleted_at IS NULL';

$sqlWhere = $where ? ('WHERE ' . implode(' AND ', $where)) : '';
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM equipment $sqlWhere");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));
$stmt = $pdo->prepare("SELECT * FROM equipment $sqlWhere ORDER BY id DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$rows = $stmt->fetchAll();
?><!doctype html><html lang="th"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e(page_title('Equipment')) ?></title><link rel="stylesheet" href="assets/css/style.css"></head><body><?php include __DIR__ . '/partials/nav.php'; ?><main class="main"><section class="card"><div class="section-head"><h1>Equipment</h1><div><a class="btn" href="equipment_export.php?<?= e(query(['type'=>'csv'])) ?>">Export CSV</a><a class="btn outline" href="equipment_export.php?<?= e(query(['type'=>'xls'])) ?>">Export Excel</a></div></div>
<form class="filters" method="get">
<input name="search" placeholder="ค้นหารหัสหรือชื่อ" value="<?= e($search) ?>">
<input name="category" placeholder="หมวดหมู่" value="<?= e($category) ?>">
<select name="trashed"><option value="" <?= $trashed===''?'selected':'' ?>>ปกติ</option><option value="with" <?= $trashed==='with'?'selected':'' ?>>รวมที่ลบ</option><option value="only" <?= $trashed==='only'?'selected':'' ?>>เฉพาะที่ลบ</option></select>
<button class="btn primary" type="submit">ค้นหา</button>
</form>
<form class="grid-form" method="post" action="equipment_save.php" enctype="multipart/form-data">
<input name="code" placeholder="รหัสอุปกรณ์" required>
<input name="name" placeholder="ชื่ออุปกรณ์" required>
<input name="category" placeholder="หมวดหมู่" required>
<input name="unit" placeholder="หน่วย" required>
<input name="total_qty" type="number" min="0" placeholder="จำนวนทั้งหมด" required>
<input name="available_qty" type="number" min="0" placeholder="จำนวนพร้อมใช้" required>
<input name="location_name" placeholder="ที่เก็บ">
<input name="image" type="file" accept="image/*">
<button class="btn primary" type="submit">เพิ่มอุปกรณ์</button>
</form>
<table class="table"><thead><tr><th>รหัส</th><th>ชื่อ</th><th>หมวด</th><th>คงเหลือ</th><th>สถานะ</th><th>จัดการ</th></tr></thead><tbody><?php foreach($rows as $row): ?><tr><td><?= e($row['code']) ?></td><td><?= e($row['name']) ?></td><td><?= e($row['category']) ?></td><td><?= (int)$row['available_qty'] ?>/<?= (int)$row['total_qty'] ?></td><td><?= $row['deleted_at'] ? 'ลบแล้ว' : 'ใช้งาน' ?></td><td class="actions"><a class="mini-btn" href="equipment_edit.php?id=<?= (int)$row['id'] ?>">แก้ไข</a><?php if(!$row['deleted_at']): ?><a class="mini-btn" href="equipment_delete.php?id=<?= (int)$row['id'] ?>">soft delete</a><?php else: ?><a class="mini-btn" href="equipment_restore.php?id=<?= (int)$row['id'] ?>">กู้คืน</a><?php endif; ?><a class="mini-btn" target="_blank" href="barcode_label.php?id=<?= (int)$row['id'] ?>">label</a></td></tr><?php endforeach; ?></tbody></table>
<div class="pagination"><?php for($i=1;$i<=$totalPages;$i++): ?><a class="<?= $i===$page?'page active':'page' ?>" href="?<?= e(query(['page'=>$i])) ?>"><?= $i ?></a><?php endfor; ?></div>
</section></main></div></body></html>
