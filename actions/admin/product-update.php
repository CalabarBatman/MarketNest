<?php
/**
 * MarketNest — Admin Action: Update Product
 * Updates an existing product's details and optionally replaces its image.
 */

require_once '../../config/auth.php';
require_once '../../config/db.php';
require_once '../../config/inventory.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /marketnest/admin/products.php');
    exit;
}

$id           = (int)  ($_POST['id']            ?? 0);
$name         = trim(  $_POST['name']           ?? '');
$description  = trim(  $_POST['description']    ?? '');
$price        = (float)($_POST['price']         ?? 0);
$stock        = (int)  ($_POST['stock']         ?? 0);
$currentImage = trim(  $_POST['current_image']  ?? '');

if ($id <= 0 || $name === '' || $price <= 0) {
    header('Location: /marketnest/admin/products.php?error=Invalid+data');
    exit;
}

// Handle image upload (optional — keep existing if no new file)
$imageName = $currentImage ?: null;
if (!empty($_FILES['image']['name'])) {
    $allowed  = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $maxSize  = 5 * 1024 * 1024;
    $fileTmp  = $_FILES['image']['tmp_name'];
    $fileSize = $_FILES['image']['size'];
    $fileMime = mime_content_type($fileTmp);
    $fileExt  = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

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

    // Delete old image file if it existed
    if ($currentImage && file_exists($uploadDir . $currentImage)) {
        unlink($uploadDir . $currentImage);
    }
}

$pdo = db();

$stmt = $pdo->prepare(
    'UPDATE products SET product_name = ?, description = ?, price = ?, stock = ?, image = ? WHERE product_id = ?'
);
$stmt->execute([$name, $description, $price, $stock, $imageName, $id]);

// Keep the inventory table (stock + status) in sync
setProductStock($pdo, $id, $stock, $_SESSION['admin_username'] ?? 'admin');

header('Location: /marketnest/admin/products.php?success=Product+updated');
exit;
