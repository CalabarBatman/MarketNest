<?php
/**
 * MarketNest — Admin Action: Bulk Inventory Update
 * Saves the stock levels from the Inventory page form.
 * Updates both products.stock (shown in the shop) and the inventory table.
 */

require_once '../../config/auth.php';
require_once '../../config/db.php';
require_once '../../config/inventory.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /marketnest/admin/inventory.php');
    exit;
}

$productIds = $_POST['product_id'] ?? [];
$stocks     = $_POST['stock']      ?? [];

// Both arrays must have the same length
if (!is_array($productIds) || !is_array($stocks) || count($productIds) !== count($stocks)) {
    header('Location: /marketnest/admin/inventory.php?error=Data+mismatch');
    exit;
}

$pdo = db();
$adminUser = $_SESSION['admin_username'] ?? 'admin';

$pdo->beginTransaction();
foreach ($productIds as $i => $productId) {
    $productId = (int)$productId;
    $qty       = (int)$stocks[$i];
    if ($productId > 0 && $qty >= 0) {
        setProductStock($pdo, $productId, $qty, $adminUser);
    }
}
$pdo->commit();

header('Location: /marketnest/admin/inventory.php?success=Inventory+updated');
exit;
