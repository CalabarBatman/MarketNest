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
                        <span class="badge <?= $badge ?>"><?= $order['status'] ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
