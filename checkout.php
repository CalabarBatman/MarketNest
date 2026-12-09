<?php
/**
 * MarketNest — Checkout Page
 * Requires login. Passes cart data from JS to the order action.
 */

$pageTitle = 'Checkout';
$activeNav = 'checkout';
include 'includes/header.php';

// User must be logged in to checkout
requireLogin();

// Pre-fill form with the user's saved info if available
$user = null;
$stmt = db()->prepare('SELECT * FROM user WHERE UserID = ? LIMIT 1');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>

<h2 class="mb-4">Checkout</h2>

<?php if (isset($_GET['error'])): ?>
<div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div class="row">

    <!-- Checkout form -->
    <div class="col-md-7">
        <div class="card p-4 mb-4">
            <h5>Shipping Information</h5>
            <form method="POST" action="actions/orders/place.php" id="checkout-form">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text" name="first_name" class="form-control" required
                               value="<?= htmlspecialchars($user['Fname'] ?? '') ?>" placeholder="John">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="last_name" class="form-control" required
                               value="<?= htmlspecialchars($user['Lname'] ?? '') ?>" placeholder="Doe">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required
                           value="<?= htmlspecialchars($user['EmailAddress'] ?? '') ?>" placeholder="john@email.com">
                </div>

                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" class="form-control" required placeholder="123 Main St">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control" required placeholder="Toronto">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Postal Code</label>
                        <input type="text" name="postal" class="form-control" required placeholder="A1B 2C3">
                    </div>
                </div>

                <h5 class="mt-3">Payment</h5>
                <div class="mb-3">
                    <label class="form-label">Card Number</label>
                    <input type="text" name="card_number" class="form-control" placeholder="1234 5678 9012 3456">
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Expiry</label>
                        <input type="text" name="card_expiry" class="form-control" placeholder="MM/YY">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">CVV</label>
                        <input type="text" name="card_cvv" class="form-control" placeholder="123">
                    </div>
                </div>

                <!-- Hidden field: cart data is put here by JavaScript before submitting -->
                <input type="hidden" name="cart_json" id="cart-json-input">

                <button type="submit" class="btn btn-primary btn-lg w-100">Place Order</button>
            </form>
        </div>
    </div>

    <!-- Order summary (from localStorage) -->
    <div class="col-md-5">
        <div class="card p-3">
            <h5>Order Summary</h5>
            <div id="checkout-summary">
                <p class="text-muted">Loading...</p>
            </div>
        </div>
    </div>

</div>

<script>
// main.js calls onCartReady() once the cart is loaded
function onCartReady() {
    var cart = getCart();
    var total = 0;
    var html  = '';

    // If cart is empty, warn the user
    if (cart.length === 0) {
        document.getElementById('checkout-summary').innerHTML =
            '<p class="text-muted">Your cart is empty. <a href="products.php">Go shopping first.</a></p>';
        document.querySelector('[type="submit"]').disabled = true;
        return;
    }

    // Build the order summary list
    for (var i = 0; i < cart.length; i++) {
        var item = cart[i];
        total += item.price * item.qty;
        html += '<div class="d-flex justify-content-between mb-1">' +
            '<span>' + item.name + ' x' + item.qty + '</span>' +
            '<span>$' + (item.price * item.qty).toFixed(2) + '</span>' +
            '</div>';
    }
    html += '<hr>';
    html += '<div class="d-flex justify-content-between">' +
        '<strong>Total:</strong>' +
        '<strong class="text-primary">$' + total.toFixed(2) + '</strong>' +
        '</div>';

    document.getElementById('checkout-summary').innerHTML = html;
}

// Before the form submits, put the cart JSON into the hidden field
document.getElementById('checkout-form').addEventListener('submit', function() {
    document.getElementById('cart-json-input').value = JSON.stringify(getCart());
});
</script>

<?php include 'includes/footer.php'; ?>
