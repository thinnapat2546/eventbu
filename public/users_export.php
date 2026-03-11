<?php
require __DIR__ . '/bootstrap.php';
App\Core\Permission::require('reports.export');
$type = $_GET['type'] ?? 'csv';
$search = trim($_GET['search'] ?? '');
$params = [];
$where = [];
if ($search !== '') { $where[] = '(name LIKE :search OR email LIKE :search)'; $params['search'] = '%' . $search . '%'; }
$sqlWhere = $where ? ('WHERE ' . implode(' AND ', $where)) : '';
$stmt = $pdo->prepare("SELECT id,name,email,role,faculty,major,is_active,created_at FROM users $sqlWhere ORDER BY id DESC");

$stmt->execute($params);
$rows = $stmt->fetchAll();
$data = [];
foreach ($rows as $row) $data[] = [$row['id'], $row['name'], $row['email'], $row['role'], $row['faculty'], $row['major'], $row['is_active'], $row['created_at']];
if ($type === 'xls') App\Services\Exporter::xls('users_export.xls', ['ID', 'Name', 'Email', 'Role', 'Faculty', 'Major', 'Active', 'Created'], $data);
App\Services\Exporter::csv('users_export.csv', ['ID', 'Name', 'Email', 'Role', 'Faculty', 'Major', 'Active', 'Created'], $data);
