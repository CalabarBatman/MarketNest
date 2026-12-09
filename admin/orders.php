<?php
/**
 * MarketNest — Admin: Manage Orders
 * Loads all orders from the database, allows status updates and CSV export.
 */

$pageTitle = 'Manage Orders';
$activeNav = 'orders';
include '../includes/admin_header.php';

$pdo = db();

// Load all orders, newest first
$orders = $pdo->query(
    'SELECT * FROM orders ORDER BY CreatedAt DESC'
)->fetchAll();

// Load the items (order_items table) for these orders, grouped by order number
$itemsByOrder = [];
if (!empty($orders)) {
    $itemStmt = db()->prepare(
        'SELECT oi.order_number, oi.quantity, oi.price, p.product_name
         FROM order_items oi
         JOIN products p ON oi.product_id = p.product_id
         JOIN orders o ON oi.order_number = o.order_number
         
         ORDER BY oi.item_id'
    );
    $itemStmt->execute([]);
    foreach ($itemStmt->fetchAll() as $row) {
        $itemsByOrder[$row['order_number']][] = $row;
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Orders</h2>
    <!-- Export button submits to a PHP script that sends a CSV download -->
    <form method="POST" action="../actions/admin/orders-export.php">
        <button type="submit" class="btn btn-secondary">Export CSV</button>
    </form>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
<?php endif; ?>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Items</th>
                    <th>Update Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                <tr><td colspan="8" class="text-muted text-center">No orders yet.</td></tr>
                <?php else: ?>
                <?php foreach ($orders as $o): ?>
                <tr>
                    <td><?= htmlspecialchars($o['order_number']) ?></td>
                    <td><?= htmlspecialchars($o['customer_name']) ?></td>
                    <td><?= htmlspecialchars($o['email']) ?></td>
                    <td><?= $o['order_date'] ?></td>
                    <td>$<?= number_format($o['total'], 2) ?></td>
                    <td>
                        <?php
                        $badgeClass = match($o['status']) {
                            'Delivered' => 'bg-success',
                            'Shipped'   => 'bg-primary',
                            'Cancelled' => 'bg-danger',
                            default     => 'bg-warning text-dark',
                        };
                        ?>
                        <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($o['status']) ?></span>
                    </td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-secondary"
                                data-bs-toggle="collapse" data-bs-target="#items-<?= htmlspecialchars($o['order_number']) ?>">
                            View items (<?= count($itemsByOrder[$o['order_number']] ?? []) ?>)
                        </button>
                    </td>
                    <td>
                        <!-- Mini form: pick a new status and click Update -->
                        <form method="POST" action="../actions/admin/order-status.php" class="d-flex gap-1">
                            <input type="hidden" name="order_number" value="<?= htmlspecialchars($o['order_number']) ?>">
                            <select name="status" class="form-select form-select-sm" style="width:120px">
                                <?php foreach (['Pending','Shipped','Delivered','Cancelled'] as $st): ?>
                                <option <?= $o['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Update</button>
                        </form>
                    </td>
                </tr>
                <tr class="collapse" id="items-<?= htmlspecialchars($o['order_number']) ?>">
                    <td colspan="8" class="bg-light">
                        <?php $its = $itemsByOrder[$o['order_number']] ?? []; ?>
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
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/admin_footer.php'; ?>
