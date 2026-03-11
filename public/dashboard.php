<?php
require __DIR__ . '/bootstrap.php';
$usersCount = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$equipmentCount = (int)$pdo->query("SELECT COUNT(*) FROM equipment WHERE deleted_at IS NULL")->fetchColumn();
$auditCount = (int)$pdo->query("SELECT COUNT(*) FROM audit_logs")->fetchColumn();
$movementCount = (int)$pdo->query("SELECT COUNT(*) FROM stock_movements")->fetchColumn();
?><!doctype html><html lang="th"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e(page_title('Dashboard')) ?></title><link rel="stylesheet" href="assets/css/style.css"></head><body><?php include __DIR__ . '/partials/nav.php'; ?><main class="main"><section class="card hero"><h1>Enterprise Dashboard</h1><p>เวอร์ชันนี้เพิ่ม user management, audit, exports, barcode bulk print, SMTP และ pagination/filter จริง</p><div class="stats"><div><strong><?= $usersCount ?></strong><span>Users</span></div><div><strong><?= $equipmentCount ?></strong><span>Equipment</span></div><div><strong><?= $movementCount ?></strong><span>Movements</span></div><div><strong><?= $auditCount ?></strong><span>Audit Logs</span></div></div></section></main></body></html>
