<?php
/**
 * MarketNest — Admin Action: Add Setting
 * Inserts a new key/value row into admin_settings.
 */

require_once '../../config/auth.php';
require_once '../../config/db.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /marketnest/admin/settings.php');
    exit;
}

$key   = strtolower(trim($_POST['setting_key'] ?? ''));
$value = trim($_POST['setting_value'] ?? '');

if (!preg_match('/^[a-z0-9_]{1,100}$/', $key)) {
    header('Location: /marketnest/admin/settings.php?error=Key+must+use+lowercase+letters,+numbers+and+underscores');
    exit;
}

$pdo = db();
$exists = $pdo->prepare('SELECT COUNT(*) FROM admin_settings WHERE setting_key = ?');
$exists->execute([$key]);
if ($exists->fetchColumn() > 0) {
    header('Location: /marketnest/admin/settings.php?error=That+setting+already+exists');
    exit;
}

$stmt = $pdo->prepare('INSERT INTO admin_settings (setting_key, setting_value, CreatedBy) VALUES (?, ?, ?)');
$stmt->execute([$key, $value, $_SESSION['admin_username'] ?? 'admin']);

header('Location: /marketnest/admin/settings.php?success=Setting+added');
exit;
