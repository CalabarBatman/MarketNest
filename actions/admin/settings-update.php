<?php
/**
 * MarketNest — Admin Action: Update Settings
 * Saves the edited values from the Settings page into admin_settings.
 */

require_once '../../config/auth.php';
require_once '../../config/db.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /marketnest/admin/settings.php');
    exit;
}

$settings = $_POST['settings'] ?? [];
if (!is_array($settings)) {
    header('Location: /marketnest/admin/settings.php?error=Invalid+data');
    exit;
}

// Only existing keys are updated; the WHERE clause ignores anything unknown
$stmt = db()->prepare('UPDATE admin_settings SET setting_value = ? WHERE setting_key = ?');
foreach ($settings as $key => $value) {
    $stmt->execute([trim((string)$value), (string)$key]);
}

header('Location: /marketnest/admin/settings.php?success=Settings+saved');
exit;
