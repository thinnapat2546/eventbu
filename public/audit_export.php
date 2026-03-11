<?php
require __DIR__ . '/bootstrap.php';
App\Core\Permission::require('reports.export');
$type = $_GET['type'] ?? 'csv';
$search = trim($_GET['search'] ?? '');
$params = [];
$where = [];
if ($search !== '') { $where[] = '(user_name LIKE :search OR action LIKE :search OR entity_type LIKE :search OR meta_json LIKE :search)'; $params['search'] = '%' . $search . '%'; }
$sqlWhere = $where ? ('WHERE ' . implode(' AND ', $where)) : '';
$stmt = $pdo->prepare("SELECT user_name,action,entity_type,entity_id,meta_json,created_at FROM audit_logs $sqlWhere ORDER BY id DESC");

$stmt->execute($params);
$rows = $stmt->fetchAll();
$data = [];
foreach ($rows as $row) $data[] = [$row['user_name'], $row['action'], $row['entity_type'], $row['entity_id'], $row['meta_json'], $row['created_at']];
if ($type === 'xls') App\Services\Exporter::xls('audit_export.xls', ['User', 'Action', 'Entity Type', 'Entity ID', 'Meta', 'Created'], $data);
App\Services\Exporter::csv('audit_export.csv', ['User', 'Action', 'Entity Type', 'Entity ID', 'Meta', 'Created'], $data);
