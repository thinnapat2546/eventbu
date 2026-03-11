<?php
$root = dirname(__DIR__, 2);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
$dbName = trim($_POST['db_name'] ?? '');
$dbUser = trim($_POST['db_user'] ?? '');
$dbPass = (string)($_POST['db_pass'] ?? '');
$adminName = trim($_POST['admin_name'] ?? '');
$adminEmail = trim($_POST['admin_email'] ?? '');
$adminPass = (string)($_POST['admin_pass'] ?? '');
if (!$dbName || !$dbUser || !$adminName || !filter_var($adminEmail, FILTER_VALIDATE_EMAIL) || strlen($adminPass) < 8) die('ข้อมูลติดตั้งไม่ถูกต้อง');
$pdo = new PDO('mysql:host=127.0.0.1;port=3306;charset=utf8mb4', $dbUser, $dbPass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$pdo->exec("USE `{$dbName}`");
$pdo->exec(file_get_contents($root . '/database/schema.sql'));
$stmt = $pdo->prepare('INSERT INTO users (name,email,password_hash,role,created_at) VALUES (?,?,?,?,NOW()) ON DUPLICATE KEY UPDATE role=VALUES(role), updated_at=NOW()');
$stmt->execute([$adminName, $adminEmail, password_hash($adminPass, PASSWORD_DEFAULT), 'admin']);
$config = "<?php\nreturn [\n    'app_name' => 'Event Borrowing System',\n    'base_url' => '',\n    'db' => [\n        'host' => '127.0.0.1',\n        'port' => '3306',\n        'database' => '{$dbName}',\n        'username' => '{$dbUser}',\n        'password' => '{$dbPass}',\n        'charset' => 'utf8mb4',\n    ],\n    'mail' => ['enabled' => false, 'host' => '', 'port' => 587, 'username' => '', 'password' => '', 'from_email' => '', 'from_name' => 'Event Borrowing System', 'secure' => 'tls'],\n    'line' => ['enabled' => false, 'channel_access_token' => '', 'default_to_user_id' => ''],\n];\n";
file_put_contents($root . '/config/app.php', $config);
header('Location: ../index.php'); exit;
