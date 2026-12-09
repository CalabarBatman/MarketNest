<?php
/**
 * MarketNest — Admin Dashboard
 * Shows live statistics pulled from the database.
 */

$pageTitle = 'Dashboard';
$activeNav = 'dashboard';
include '../includes/admin_header.php';

$pdo = db();

// Count total orders
$totalOrders = $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();

// Sum all order totals for total revenue
$totalRevenue = $pdo->query('SELECT SUM(total) FROM orders')->fetchColumn() ?? 0;

// Count registered customers
$totalCustomers = $pdo->query('SELECT COUNT(*) FROM user')->fetchColumn();

// Count products
$totalProducts = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();

// Get the 5 most recent orders
$recentOrders = $pdo->query(
    'SELECT * FROM orders ORDER BY CreatedAt DESC LIMIT 5'
)->fetchAll();
?>

<h2 class="mb-4">Dashboard</h2>

<!-- Stat cards — real numbers from the database -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-primary p-3">
            <h6>Total Orders</h6>
            <h2><?= $totalOrders ?></h2>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-success p-3">
            <h6>Total Revenue</h6>
            <h2>$<?= number_format($totalRevenue, 2) ?></h2>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-info p-3">
            <h6>Customers</h6>
            <h2><?= $totalCustomers ?></h2>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-white bg-warning p-3">
            <h6>Products</h6>
            <h2><?= $totalProducts ?></h2>
        </div>
    </div>
</div>

<!-- Recent orders table -->
<div class="card p-3">
    <h5>Recent Orders</h5>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentOrders)): ?>
                <tr><td colspan="5" class="text-muted text-center">No orders yet.</td></tr>
                <?php else: ?>
                <?php foreach ($recentOrders as $order): ?>
                <tr>
                    <td><?= htmlspecialchars($order['order_number']) ?></td>
                    <td><?= htmlspecialchars($order['customer_name']) ?></td>
                    <td><?= $order['order_date'] ?></td>
                    <td>$<?= number_format($order['total'], 2) ?></td>
                    <td>
                        <?php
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
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <a href="orders.php" class="btn btn-sm btn-outline-primary">View All Orders</a>
</div>

<?php include '../includes/admin_footer.php'; ?>
