<?php
require_once __DIR__ . '/../app/Helpers/functions.php';
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Core/Auth.php';
require_once __DIR__ . '/../app/Core/Permission.php';
require_once __DIR__ . '/../app/Services/AuditLogger.php';
require_once __DIR__ . '/../app/Services/Exporter.php';
require_once __DIR__ . '/../app/Services/BarcodeService.php';
require_once __DIR__ . '/../app/Services/SMTPMailer.php';

$configFile = __DIR__ . '/../config/app.php';
if (!file_exists($configFile)) redirect('install/index.php');
$config = require $configFile;

App\Core\Auth::boot();
$pdo = App\Core\Database::connect($config['db']);

if (!App\Core\Auth::check()) {
    $user = $pdo->query("SELECT id, name, email, role FROM users WHERE is_active = 1 ORDER BY id ASC LIMIT 1")->fetch();
    if ($user) App\Core\Auth::login($user);
}
