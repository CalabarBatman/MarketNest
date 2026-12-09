<?php
/**
 * MarketNest — Admin Action: Update Product
 * Updates an existing product's name, price and description,
 * and updates its stock level in the inventory table.
 */

require_once '../../config/auth.php';
require_once '../../config/db.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /marketnest/admin/products.php');
    exit;
}

$id          = (int)  ($_POST['id']          ?? 0);
$name        = trim(  $_POST['name']         ?? '');
$description = trim(  $_POST['description']  ?? '');
$price       = (float)($_POST['price']       ?? 0);
$stock       = (int)  ($_POST['stock']       ?? 0);

if ($id <= 0 || $name === '' || $price <= 0) {
    header('Location: /marketnest/admin/products.php?error=Invalid+data');
    exit;
}

$pdo = db();

// Update the product record — stock lives in the products table
$stmt = $pdo->prepare(
    'UPDATE products SET product_name = ?, description = ?, price = ?, stock = ? WHERE product_id = ?'
);
$stmt->execute([$name, $description, $price, $stock, $id]);

// Also keep the inventory table in sync
$inv = $pdo->prepare(
    'INSERT INTO inventory (product_id, stock) VALUES (?, ?)
     ON DUPLICATE KEY UPDATE stock = VALUES(stock)'
);
$inv->execute([$id, $stock]);

header('Location: /marketnest/admin/products.php?success=Product+updated');
exit;
