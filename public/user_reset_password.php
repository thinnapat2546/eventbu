<?php
require __DIR__ . '/bootstrap.php';
App\Core\Permission::require('users.reset_password');
$id = (int)($_GET['id'] ?? ($_POST['id'] ?? 0));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = (string)($_POST['password'] ?? '');
    if (strlen($password) < 8) die('รหัสผ่านต้องอย่างน้อย 8 ตัวอักษร');
    $pdo->prepare('UPDATE users SET password_hash=?, updated_at=NOW() WHERE id=?')->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
    (new App\Services\AuditLogger($pdo))->log('reset_password', 'user', $id);
    redirect('users.php');
}
?><!doctype html><html lang="th"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e(page_title('Reset Password')) ?></title><link rel="stylesheet" href="assets/css/style.css"></head><body><?php include __DIR__ . '/partials/nav.php'; ?><main class="main"><section class="card"><h1>รีเซ็ตรหัสผ่าน</h1><form class="grid-form" method="post"><input type="hidden" name="id" value="<?= $id ?>"><input name="password" type="password" placeholder="รหัสผ่านใหม่ (อย่างน้อย 8 ตัว)" required><button class="btn primary" type="submit">บันทึกรหัสผ่านใหม่</button></form></section></main></div></body></html>
