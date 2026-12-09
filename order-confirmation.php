<?php
/**
 * MarketNest — Order Confirmation Page
 * Shows the order number after a successful purchase.
 */

$pageTitle = 'Order Confirmed';
$activeNav = 'orders';
include 'includes/header.php';

// Get the order number saved by the place.php action
$orderNum = $_SESSION['last_order'] ?? null;

// Clear it from session so it doesn't show again on refresh
if ($orderNum) {
    unset($_SESSION['last_order']);
}
?>

<div class="text-center py-5">
    <span style="font-size:5rem">✅</span>
    <h2 class="mt-3">Order Placed Successfully!</h2>
    <p class="text-muted lead">Thank you for shopping with MarketNest.</p>

    <?php if ($orderNum): ?>
        <p>Your order number is: <strong>#<?= htmlspecialchars($orderNum) ?></strong></p>
    <?php endif; ?>

    <div class="mt-4">
        <a href="order-history.php" class="btn btn-primary me-2">View My Orders</a>
        <a href="products.php" class="btn btn-secondary">Continue Shopping</a>
    </div>
</div>

<!-- Clear the cart in localStorage after a successful order -->
<script>
// Runs after main.js has loaded the cart
function onCartReady() {
    clearCart();
}
</script>

<?php include 'includes/footer.php'; ?>
