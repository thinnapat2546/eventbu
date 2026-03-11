<?php
require __DIR__ . '/bootstrap.php';
App\Core\Permission::require('users.view');

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;
$search = trim($_GET['search'] ?? '');
$role = trim($_GET['role'] ?? '');
$status = trim($_GET['status'] ?? '');

$where = [];
$params = [];
if ($search !== '') {
    $where[] = '(name LIKE :search OR email LIKE :search)';
    $params['search'] = '%' . $search . '%';
}
if ($role !== '') {
    $where[] = 'role = :role';
    $params['role'] = $role;
}
if ($status !== '') {
    $where[] = 'is_active = :status';
    $params['status'] = $status === 'active' ? 1 : 0;
}
$sqlWhere = $where ? ('WHERE ' . implode(' AND ', $where)) : '';
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM users $sqlWhere");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));

$stmt = $pdo->prepare("SELECT * FROM users $sqlWhere ORDER BY id DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$rows = $stmt->fetchAll();
?><!doctype html><html lang="th"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e(page_title('Users')) ?></title><link rel="stylesheet" href="assets/css/style.css"></head><body><?php include __DIR__ . '/partials/nav.php'; ?><main class="main"><section class="card"><div class="section-head"><h1>User Management</h1><div><a class="btn" href="users_export.php?<?= e(query(['type'=>'csv'])) ?>">Export CSV</a><a class="btn outline" href="users_export.php?<?= e(query(['type'=>'xls'])) ?>">Export Excel</a></div></div>
<form class="filters" method="get">
<input name="search" placeholder="ค้นหาชื่อหรืออีเมล" value="<?= e($search) ?>">
<select name="role"><option value="">ทุก role</option><option value="admin" <?= $role==='admin'?'selected':'' ?>>admin</option><option value="borrower" <?= $role==='borrower'?'selected':'' ?>>borrower</option><option value="advisor" <?= $role==='advisor'?'selected':'' ?>>advisor</option><option value="store" <?= $role==='store'?'selected':'' ?>>store</option><option value="staff" <?= $role==='staff'?'selected':'' ?>>staff</option></select>
<select name="status"><option value="">ทุกสถานะ</option><option value="active" <?= $status==='active'?'selected':'' ?>>ใช้งาน</option><option value="inactive" <?= $status==='inactive'?'selected':'' ?>>ปิดใช้งาน</option></select>
<button class="btn primary" type="submit">ค้นหา</button>
</form>
<form class="grid-form" method="post" action="users_save.php">
<input name="name" placeholder="ชื่อผู้ใช้" required>
<input name="email" placeholder="อีเมล" type="email" required>
<input name="password" placeholder="รหัสผ่านเริ่มต้น" type="password" required>
<select name="role" required><option value="admin">admin</option><option value="borrower">borrower</option><option value="advisor">advisor</option><option value="store">store</option><option value="staff">staff</option></select>
<input name="faculty" placeholder="คณะ">
<input name="major" placeholder="สาขา">
<button class="btn primary" type="submit">เพิ่มผู้ใช้</button>
</form>
<table class="table"><thead><tr><th>ID</th><th>ชื่อ</th><th>อีเมล</th><th>Role</th><th>คณะ/สาขา</th><th>สถานะ</th><th>จัดการ</th></tr></thead><tbody><?php foreach($rows as $row): ?><tr><td><?= (int)$row['id'] ?></td><td><?= e($row['name']) ?></td><td><?= e($row['email']) ?></td><td><span class="badge"><?= e($row['role']) ?></span></td><td><?= e(trim(($row['faculty'] ?? '') . ' / ' . ($row['major'] ?? ''), ' /')) ?></td><td><?= $row['is_active'] ? 'ใช้งาน' : 'ปิดใช้งาน' ?></td><td class="actions"><a class="mini-btn" href="user_edit.php?id=<?= (int)$row['id'] ?>">แก้ไข</a><a class="mini-btn" href="user_reset_password.php?id=<?= (int)$row['id'] ?>">รีเซ็ตรหัสผ่าน</a><a class="mini-btn" href="users_toggle.php?id=<?= (int)$row['id'] ?>">สลับสถานะ</a></td></tr><?php endforeach; ?></tbody></table>
<div class="pagination"><?php for($i=1;$i<=$totalPages;$i++): ?><a class="<?= $i===$page?'page active':'page' ?>" href="?<?= e(query(['page'=>$i])) ?>"><?= $i ?></a><?php endfor; ?></div>
</main></div></body></html>
