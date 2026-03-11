<?php
require __DIR__ . '/bootstrap.php';
App\Core\Permission::require('audit.view');

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;
$action = trim($_GET['action'] ?? '');
$entity = trim($_GET['entity'] ?? '');
$search = trim($_GET['search'] ?? '');

$where = [];
$params = [];
if ($action !== '') { $where[] = 'action = :action'; $params['action'] = $action; }
if ($entity !== '') { $where[] = 'entity_type = :entity'; $params['entity'] = $entity; }
if ($search !== '') { $where[] = '(user_name LIKE :search OR meta_json LIKE :search)'; $params['search'] = '%' . $search . '%'; }
$sqlWhere = $where ? ('WHERE ' . implode(' AND ', $where)) : '';
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM audit_logs $sqlWhere");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));
$stmt = $pdo->prepare("SELECT * FROM audit_logs $sqlWhere ORDER BY id DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$rows = $stmt->fetchAll();
?><!doctype html><html lang="th"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e(page_title('Audit Logs')) ?></title><link rel="stylesheet" href="assets/css/style.css"></head><body><?php include __DIR__ . '/partials/nav.php'; ?><main class="main"><section class="card"><div class="section-head"><h1>Audit Logs</h1><div><a class="btn" href="audit_export.php?<?= e(query(['type'=>'csv'])) ?>">Export CSV</a><a class="btn outline" href="audit_export.php?<?= e(query(['type'=>'xls'])) ?>">Export Excel</a></div></div>
<form class="filters" method="get">
<input name="search" placeholder="ค้นหา user/meta" value="<?= e($search) ?>">
<input name="action" placeholder="action" value="<?= e($action) ?>">
<input name="entity" placeholder="entity_type" value="<?= e($entity) ?>">
<button class="btn primary" type="submit">ค้นหา</button>
</form>
<table class="table"><thead><tr><th>เวลา</th><th>ผู้ใช้</th><th>Action</th><th>Entity</th><th>Meta</th></tr></thead><tbody><?php foreach($rows as $row): ?><tr><td><?= e($row['created_at']) ?></td><td><?= e($row['user_name']) ?></td><td><?= e($row['action']) ?></td><td><?= e($row['entity_type']) ?> #<?= (int)$row['entity_id'] ?></td><td><small><?= e((string)$row['meta_json']) ?></small></td></tr><?php endforeach; ?></tbody></table>
<div class="pagination"><?php for($i=1;$i<=$totalPages;$i++): ?><a class="<?= $i===$page?'page active':'page' ?>" href="?<?= e(query(['page'=>$i])) ?>"><?= $i ?></a><?php endfor; ?></div>
</section></main></div></body></html>
