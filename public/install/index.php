<?php
$root = dirname(__DIR__, 2);
$checks = [
    'PHP >= 8.1' => version_compare(PHP_VERSION, '8.1', '>='),
    'PDO' => extension_loaded('pdo'),
    'PDO MySQL' => extension_loaded('pdo_mysql'),
    'config writable' => is_writable($root . '/config'),
    'uploads writable' => is_writable($root . '/public/assets/uploads/equipment'),
];
$allOk = !in_array(false, $checks, true);
?><!doctype html><html lang="th"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="../assets/css/style.css"><title>Install</title></head><body><div class="install-wrap"><div class="card"><h1>ติดตั้งระบบ</h1><p>Step 1: ตรวจสอบระบบ</p><table class="table"><?php foreach ($checks as $label => $ok): ?><tr><td><?= htmlspecialchars($label) ?></td><td><?= $ok ? '✅' : '❌' ?></td></tr><?php endforeach; ?></table><?php if ($allOk): ?><a class="btn primary" href="setup.php">ถัดไป</a><?php else: ?><p>กรุณาแก้รายการที่ไม่ผ่านก่อน</p><?php endif; ?></div></div></body></html>
