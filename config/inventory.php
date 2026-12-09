<?php
/**
 * MarketNest — Inventory Helper
 * Stock is stored in two places: products.stock (shown in the shop) and
 * inventory.stock / inventory.status (used on the admin Inventory page).
 * Always change stock through these functions so both tables stay in sync.
 */

require_once __DIR__ . '/db.php';

/**
 * Works out the inventory status label from a stock number.
 */
function stockStatus(int $stock): string {
    if ($stock <= 0)  return 'Out of Stock';
    if ($stock <= 10) return 'Low Stock';
    return 'In Stock';
}

/**
 * Sets a product's stock to an exact number in both tables.
 */
function setProductStock(PDO $pdo, int $productId, int $stock, string $createdBy = 'admin'): void {
    $stock = max(0, $stock);

    $pdo->prepare('UPDATE products SET stock = ? WHERE product_id = ?')
        ->execute([$stock, $productId]);

    $pdo->prepare(
        'INSERT INTO inventory (product_id, stock, status, CreatedBy) VALUES (?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE stock = VALUES(stock), status = VALUES(status)'
    )->execute([$productId, $stock, stockStatus($stock), $createdBy]);
}
