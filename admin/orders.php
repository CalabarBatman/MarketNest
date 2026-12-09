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
                    <th>Update Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                <tr><td colspan="7" class="text-muted text-center">No orders yet.</td></tr>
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
                        <span class="badge <?= $badgeClass ?>"><?= $o['status'] ?></span>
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
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/admin_footer.php'; ?>
