<?php
/**
 * MarketNest — Admin Action: Add Product
 * Inserts a new product into the products table,
 * then adds a matching inventory row.
 */

require_once '../../config/auth.php';
require_once '../../config/db.php';
requireAdmin(); // redirect to admin login if not logged in

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /marketnest/admin/products.php');
    exit;
}

$name        = trim($_POST['name']        ?? '');
$description = trim($_POST['description'] ?? '');
$price       = (float)($_POST['price']    ?? 0);
$stock       = (int)  ($_POST['stock']    ?? 0);
$category    = trim($_POST['category']    ?? '');

// Basic validation
if ($name === '' || $price <= 0) {
    header('Location: /marketnest/admin/products.php?error=Name+and+price+are+required');
    exit;
}

$pdo = db();

// Insert the product row (category is a varchar matching CategoryType)
$stmt = $pdo->prepare(
    'INSERT INTO products (product_name, description, price, stock, category, CreatedBy)
     VALUES (?, ?, ?, ?, ?, ?)'
);
$adminUser = $_SESSION['admin_username'] ?? 'admin';
$stmt->execute([$name, $description, $price, $stock, $category, $adminUser]);

$newProductId = $pdo->lastInsertId();

// Also create an inventory row so inventory page shows this product
$inv = $pdo->prepare(
    'INSERT INTO inventory (product_id, stock, CreatedBy) VALUES (?, ?, ?)'
);
$inv->execute([$newProductId, $stock, $adminUser]);

header('Location: /marketnest/admin/products.php?success=Product+added+successfully');
exit;
