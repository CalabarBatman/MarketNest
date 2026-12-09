<?php
/**
 * MarketNest — Admin Action: Update One Product's Stock
 * Sets the stock for a single product (POST: product_id, stock).
 * Updates both products.stock and the inventory table.
 */

require_once '../../config/auth.php';
require_once '../../config/db.php';
require_once '../../config/inventory.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /marketnest/admin/inventory.php');
    exit;
}

$productId = (int)($_POST['product_id'] ?? 0);
$stock     = (int)($_POST['stock']      ?? -1);

if ($productId <= 0 || $stock < 0) {
    header('Location: /marketnest/admin/inventory.php?error=Invalid+stock+value');
    exit;
}

setProductStock(db(), $productId, $stock, $_SESSION['admin_username'] ?? 'admin');

header('Location: /marketnest/admin/inventory.php?success=Stock+updated');
exit;
