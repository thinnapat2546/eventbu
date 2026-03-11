<?php
require __DIR__ . '/bootstrap.php';
App\Core\Permission::require('barcode.print');
$rows = $pdo->query("SELECT id, code, name, barcode_value FROM equipment WHERE deleted_at IS NULL ORDER BY id DESC LIMIT 100")->fetchAll();
?><!doctype html><html lang="th"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e(page_title('Barcode Bulk')) ?></title><link rel="stylesheet" href="assets/css/style.css"></head><body><?php include __DIR__ . '/partials/nav.php'; ?><main class="main"><section class="card"><div class="section-head"><h1>Barcode Bulk Print</h1><button class="btn primary" onclick="window.print()">พิมพ์ทั้งหมด</button></div><div class="labels"><?php foreach($rows as $row): ?><div class="label-card"><div class="label-title"><?= e($row['name']) ?></div><?= App\Services\BarcodeService::renderSvg($row['barcode_value'] ?: $row['code']) ?></div><?php endforeach; ?></div></section></main></div></body></html>
