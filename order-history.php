<?php
/**
 * MarketNest — My Orders Page
 * Shows all orders placed by the logged-in user.
 */

$pageTitle = 'My Orders';
$activeNav = 'orders';
include 'includes/header.php';

// User must be logged in to see their orders
requireLogin();

// Load all orders for this user, newest first
$stmt = db()->prepare(
    'SELECT * FROM orders WHERE UserID = ? ORDER BY CreatedAt DESC'
);
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

// Load the items (order_items table) for these orders, grouped by order number
$itemsByOrder = [];
if (!empty($orders)) {
    $itemStmt = db()->prepare(
        'SELECT oi.order_number, oi.quantity, oi.price, p.product_name
         FROM order_items oi
         JOIN products p ON oi.product_id = p.product_id
         JOIN orders o ON oi.order_number = o.order_number
         WHERE o.UserID = ?
         ORDER BY oi.item_id'
    );
    $itemStmt->execute([$_SESSION['user_id']]);
    foreach ($itemStmt->fetchAll() as $row) {
        $itemsByOrder[$row['order_number']][] = $row;
    }
}
?>

<h2 class="mb-4">My Orders</h2>

<?php if (empty($orders)): ?>
    <div class="alert alert-info">
        You haven't placed any orders yet. <a href="products.php">Start shopping!</a>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Order #</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Items</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($order['order_number']) ?></strong></td>
                    <td><?= $order['order_date'] ?></td>
                    <td>$<?= number_format($order['total'], 2) ?></td>
                    <td>
                        <?php
                        // Choose badge colour based on status
                        $badge = match($order['status']) {
                            'Delivered' => 'bg-success',
                            'Shipped'   => 'bg-primary',
                            'Cancelled' => 'bg-danger',
                            default     => 'bg-warning text-dark',
                        };
                        ?>
                        <span class="badge <?= $badge ?>"><?= htmlspecialchars($order['status']) ?></span>
                    </td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-secondary"
                                data-bs-toggle="collapse" data-bs-target="#items-<?= htmlspecialchars($order['order_number']) ?>">
                            View items (<?= count($itemsByOrder[$order['order_number']] ?? []) ?>)
                        </button>
                    </td>
                </tr>
                <tr class="collapse" id="items-<?= htmlspecialchars($order['order_number']) ?>">
                    <td colspan="5" class="bg-light">
                        <?php $its = $itemsByOrder[$order['order_number']] ?? []; ?>
                        <?php if (empty($its)): ?>
                            <span class="text-muted small">No items recorded for this order.</span>
                        <?php else: ?>
                        <table class="table table-sm mb-0">
                            <thead><tr><th>Product</th><th>Qty</th><th>Price each</th><th>Subtotal</th></tr></thead>
                            <tbody>
                            <?php foreach ($its as $it): ?>
                                <tr>
                                    <td><?= htmlspecialchars($it['product_name']) ?></td>
                                    <td><?= (int)$it['quantity'] ?></td>
                                    <td>$<?= number_format($it['price'], 2) ?></td>
                                    <td>$<?= number_format($it['price'] * $it['quantity'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
