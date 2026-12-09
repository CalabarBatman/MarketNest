<?php
/**
 * MarketNest — Admin Action: Delete Product
 * Removes a product from the database.
 * The ON DELETE CASCADE in the SQL means inventory and order_items
 * rows linked to this product are removed automatically.
 */

require_once '../../config/auth.php';
require_once '../../config/db.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /marketnest/admin/products.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    header('Location: /marketnest/admin/products.php?error=Invalid+product+ID');
    exit;
}

$pdo = db();
$stmt = $pdo->prepare('DELETE FROM products WHERE product_id = ?');
$stmt->execute([$id]);

header('Location: /marketnest/admin/products.php?success=Product+deleted');
exit;
