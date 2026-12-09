<?php
/**
 * MarketNest — Admin Action: Update Order Status
 * Changes the status column on a single order row.
 */

require_once '../../config/auth.php';
require_once '../../config/db.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /marketnest/admin/orders.php');
    exit;
}

$orderNumber = trim($_POST['order_number'] ?? '');
$status      = $_POST['status'] ?? '';

// Only allow these four statuses to prevent bad data
$allowed = ['Pending', 'Shipped', 'Delivered', 'Cancelled'];
if ($orderNumber === '' || !in_array($status, $allowed)) {
    header('Location: /marketnest/admin/orders.php?error=Invalid+data');
    exit;
}

$pdo = db();
$stmt = $pdo->prepare('UPDATE orders SET status = ? WHERE order_number = ?');
$stmt->execute([$status, $orderNumber]);

header('Location: /marketnest/admin/orders.php?success=Order+status+updated');
exit;
