<?php
/**
 * MarketNest — Admin Action: Bulk Inventory Update
 * Receives two parallel arrays from the inventory form:
 *   product_id[]  — the product IDs
 *   stock[]       — the new quantities
 * Updates each row in the inventory table.
 */

require_once '../../config/auth.php';
require_once '../../config/db.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /marketnest/admin/inventory.php');
    exit;
}

$productIds = $_POST['product_id'] ?? [];
$stocks     = $_POST['stock']      ?? [];

// Both arrays must have the same length
if (count($productIds) !== count($stocks)) {
    header('Location: /marketnest/admin/inventory.php?error=Data+mismatch');
    exit;
}

$pdo = db();
$stmt = $pdo->prepare(
    'INSERT INTO inventory (product_id, stock) VALUES (?, ?)
     ON DUPLICATE KEY UPDATE stock = VALUES(stock)'
);

// Loop through every product and save its new stock value
foreach ($productIds as $i => $productId) {
    $productId = (int)$productId;
    $qty       = (int)$stocks[$i];
    if ($productId > 0 && $qty >= 0) {
        $stmt->execute([$productId, $qty]);
    }
}

header('Location: /marketnest/admin/inventory.php?success=Inventory+updated');
exit;
