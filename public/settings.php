<?php
require __DIR__ . '/bootstrap.php';
App\Core\Permission::require('settings.view');
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && App\Core\Permission::can('settings.edit')) {
    $cfg = $config;
    $cfg['mail']['enabled'] = isset($_POST['mail_enabled']);
    $cfg['mail']['host'] = trim($_POST['mail_host'] ?? '');
    $cfg['mail']['port'] = (int)($_POST['mail_port'] ?? 587);
    $cfg['mail']['username'] = trim($_POST['mail_username'] ?? '');
    $cfg['mail']['password'] = (string)($_POST['mail_password'] ?? '');
    $cfg['mail']['from_email'] = trim($_POST['mail_from_email'] ?? '');
    $cfg['mail']['from_name'] = trim($_POST['mail_from_name'] ?? 'Event Borrowing System');
    $cfg['mail']['secure'] = trim($_POST['mail_secure'] ?? 'tls');
    file_put_contents(__DIR__ . '/../config/app.php', "<?php\nreturn " . var_export($cfg, true) . ";\n");
    $message = 'บันทึกการตั้งค่าแล้ว';
}
if (isset($_POST['test_smtp']) && App\Core\Permission::can('settings.edit')) {
    try {
        $mailer = new App\Services\SMTPMailer($config['mail']);
        $mailer->send(trim($_POST['test_email'] ?? ''), 'SMTP Test', '<b>SMTP Test Success</b>');
        $message = 'ส่งอีเมลทดสอบแล้ว';
    } catch (Throwable $e) {
        $message = 'SMTP error: ' . $e->getMessage();
    }
}
?><!doctype html><html lang="th"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e(page_title('Settings')) ?></title><link rel="stylesheet" href="assets/css/style.css"></head><body><?php include __DIR__ . '/partials/nav.php'; ?><main class="main"><section class="card"><h1>Settings</h1><?php if($message): ?><div class="notice"><?= e($message) ?></div><?php endif; ?><form class="grid-form" method="post"><label class="check"><input type="checkbox" name="mail_enabled" <?= !empty($config['mail']['enabled'])?'checked':'' ?>> เปิด SMTP</label><input name="mail_host" placeholder="SMTP Host" value="<?= e($config['mail']['host'] ?? '') ?>"><input name="mail_port" type="number" value="<?= e((string)($config['mail']['port'] ?? 587)) ?>"><input name="mail_username" placeholder="SMTP Username" value="<?= e($config['mail']['username'] ?? '') ?>"><input name="mail_password" type="password" placeholder="SMTP Password" value="<?= e($config['mail']['password'] ?? '') ?>"><input name="mail_from_email" type="email" placeholder="From Email" value="<?= e($config['mail']['from_email'] ?? '') ?>"><input name="mail_from_name" placeholder="From Name" value="<?= e($config['mail']['from_name'] ?? '') ?>"><select name="mail_secure"><option value="tls" <?= ($config['mail']['secure'] ?? '')==='tls'?'selected':'' ?>>tls</option><option value="none" <?= ($config['mail']['secure'] ?? '')==='none'?'selected':'' ?>>none</option></select><button class="btn primary" type="submit">บันทึกการตั้งค่า</button></form><form class="filters" method="post"><input name="test_email" type="email" placeholder="อีเมลทดสอบ" required><button class="btn" name="test_smtp" value="1" type="submit">ส่งอีเมลทดสอบ</button></form></section></main></div></body></html>
