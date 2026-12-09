<?php
/**
 * MarketNest — Admin Action: Delete Product
 * Removes a product from the database.
 * inventory and cart rows cascade automatically (ON DELETE CASCADE).
 * order_items does NOT cascade on purpose — past orders must keep their history,
 * so a product that has been ordered cannot be deleted.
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

// Block deletion if this product appears in any past order
$check = $pdo->prepare('SELECT COUNT(*) FROM order_items WHERE product_id = ?');
$check->execute([$id]);
if ($check->fetchColumn() > 0) {
    header('Location: /marketnest/admin/products.php?error=' . urlencode(
        'This product has been ordered before, so it cannot be deleted (order history must be kept). Set its stock to 0 instead to hide it from sale.'
    ));
    exit;
}

// Get the image filename so we can remove the file too
$img = $pdo->prepare('SELECT image FROM products WHERE product_id = ?');
$img->execute([$id]);
$imageName = $img->fetchColumn();

$stmt = $pdo->prepare('DELETE FROM products WHERE product_id = ?');
$stmt->execute([$id]);

if ($imageName) {
    $path = __DIR__ . '/../../assets/images/products/' . basename($imageName);
    if (file_exists($path)) {
        unlink($path);
    }
}

header('Location: /marketnest/admin/products.php?success=Product+deleted');
exit;
