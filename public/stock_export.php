<?php
require __DIR__ . '/bootstrap.php';
App\Core\Permission::require('reports.export');
$type = $_GET['type'] ?? 'csv';
$search = trim($_GET['search'] ?? '');
$params = [];
$where = [];
if ($search !== '') { $where[] = '(movement_type LIKE :search OR note LIKE :search)'; $params['search'] = '%' . $search . '%'; }
$sqlWhere = $where ? ('WHERE ' . implode(' AND ', $where)) : '';
$stmt = $pdo->prepare("SELECT id,equipment_id,request_id,movement_type,qty,note,created_at FROM stock_movements $sqlWhere ORDER BY id DESC");

$stmt->execute($params);
$rows = $stmt->fetchAll();
$data = [];
foreach ($rows as $row) $data[] = [$row['id'], $row['equipment_id'], $row['request_id'], $row['movement_type'], $row['qty'], $row['note'], $row['created_at']];
if ($type === 'xls') App\Services\Exporter::xls('stock_export.xls', ['ID', 'Equipment ID', 'Request ID', 'Type', 'Qty', 'Note', 'Created'], $data);
App\Services\Exporter::csv('stock_export.csv', ['ID', 'Equipment ID', 'Request ID', 'Type', 'Qty', 'Note', 'Created'], $data);
