<?php
require __DIR__ . '/bootstrap.php';
App\Core\Permission::require('users.edit');
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$id]);
$user = $stmt->fetch();
if (!$user) die('ไม่พบผู้ใช้');
?><!doctype html><html lang="th"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e(page_title('Edit User')) ?></title><link rel="stylesheet" href="assets/css/style.css"></head><body><?php include __DIR__ . '/partials/nav.php'; ?><main class="main"><section class="card"><h1>แก้ไขผู้ใช้</h1><form class="grid-form" method="post" action="user_update.php"><input type="hidden" name="id" value="<?= (int)$user['id'] ?>"><input name="name" value="<?= e($user['name']) ?>" required><input name="email" type="email" value="<?= e($user['email']) ?>" required><select name="role"><option value="admin" <?= $user['role']==='admin'?'selected':'' ?>>admin</option><option value="borrower" <?= $user['role']==='borrower'?'selected':'' ?>>borrower</option><option value="advisor" <?= $user['role']==='advisor'?'selected':'' ?>>advisor</option><option value="store" <?= $user['role']==='store'?'selected':'' ?>>store</option><option value="staff" <?= $user['role']==='staff'?'selected':'' ?>>staff</option></select><input name="faculty" value="<?= e($user['faculty']) ?>" placeholder="คณะ"><input name="major" value="<?= e($user['major']) ?>" placeholder="สาขา"><button class="btn primary" type="submit">บันทึก</button></form></section></main></div></body></html>
