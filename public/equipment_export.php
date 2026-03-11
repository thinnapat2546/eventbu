<?php
require __DIR__ . '/bootstrap.php';
App\Core\Permission::require('reports.export');
$type = $_GET['type'] ?? 'csv';
$search = trim($_GET['search'] ?? '');
$params = [];
$where = [];
if ($search !== '') { $where[] = '(code LIKE :search OR name LIKE :search)'; $params['search'] = '%' . $search . '%'; }
$sqlWhere = $where ? ('WHERE ' . implode(' AND ', $where)) : 'WHERE deleted_at IS NULL';
if ($sqlWhere !== 'WHERE deleted_at IS NULL') $sqlWhere .= ' AND deleted_at IS NULL';
$stmt = $pdo->prepare("SELECT code,name,category,unit,total_qty,available_qty,location_name,barcode_value FROM equipment $sqlWhere ORDER BY id DESC");

$stmt->execute($params);
$rows = $stmt->fetchAll();
$data = [];
foreach ($rows as $row) $data[] = [$row['code'], $row['name'], $row['category'], $row['unit'], $row['total_qty'], $row['available_qty'], $row['location_name'], $row['barcode_value']];
if ($type === 'xls') App\Services\Exporter::xls('equipment_export.xls', ['Code', 'Name', 'Category', 'Unit', 'Total', 'Available', 'Location', 'Barcode'], $data);
App\Services\Exporter::csv('equipment_export.csv', ['Code', 'Name', 'Category', 'Unit', 'Total', 'Available', 'Location', 'Barcode'], $data);
