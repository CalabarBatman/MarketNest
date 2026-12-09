<?php
/**
 * MarketNest — Admin Action: Add Product
 * Inserts a new product into the products table,
 * then adds a matching inventory row.
 */

require_once '../../config/auth.php';
require_once '../../config/db.php';
require_once '../../config/inventory.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /marketnest/admin/products.php');
    exit;
}

$name        = trim($_POST['name']        ?? '');
$description = trim($_POST['description'] ?? '');
$price       = (float)($_POST['price']    ?? 0);
$stock       = (int)  ($_POST['stock']    ?? 0);
$category    = trim($_POST['category']    ?? '');

if ($name === '' || $price <= 0) {
    header('Location: /marketnest/admin/products.php?error=Name+and+price+are+required');
    exit;
}

// Handle image upload
$imageName = null;
if (!empty($_FILES['image']['name'])) {
    $allowed     = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $maxSize     = 5 * 1024 * 1024; // 5 MB
    $fileTmp     = $_FILES['image']['tmp_name'];
    $fileSize    = $_FILES['image']['size'];
    $fileMime    = mime_content_type($fileTmp);
    $fileExt     = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

    if (!in_array($fileMime, $allowed)) {
        header('Location: /marketnest/admin/products.php?error=Invalid+image+type.+Use+JPG,+PNG,+GIF+or+WEBP.');
        exit;
    }
    if ($fileSize > $maxSize) {
        header('Location: /marketnest/admin/products.php?error=Image+must+be+under+5+MB.');
        exit;
    }

    $uploadDir = __DIR__ . '/../../assets/images/products/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $imageName = uniqid('prod_', true) . '.' . $fileExt;
    if (!move_uploaded_file($fileTmp, $uploadDir . $imageName)) {
        header('Location: /marketnest/admin/products.php?error=Failed+to+upload+image.');
        exit;
    }
}

$pdo = db();
$adminUser = $_SESSION['admin_username'] ?? 'admin';

$stmt = $pdo->prepare(
    'INSERT INTO products (product_name, description, price, stock, category, image, CreatedBy)
     VALUES (?, ?, ?, ?, ?, ?, ?)'
);
$stmt->execute([$name, $description, $price, $stock, $category, $imageName, $adminUser]);

$newProductId = $pdo->lastInsertId();

// Create the matching inventory row (stock + status)
setProductStock($pdo, (int)$newProductId, $stock, $adminUser);

header('Location: /marketnest/admin/products.php?success=Product+added+successfully');
exit;
