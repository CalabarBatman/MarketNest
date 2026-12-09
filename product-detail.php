<?php
/**
 * MarketNest — Product Detail Page
 * Shows full details for one product, loaded from the database.
 */

$pageTitle = 'Product Detail';
$activeNav = 'products';

// Get the product ID from the URL (?id=5)
$id = (int)($_GET['id'] ?? 0);

include 'includes/header.php';

// If no ID was given, redirect to the shop
if ($id === 0) {
    echo '<div class="alert alert-danger">No product selected. <a href="products.php">Go back to shop</a></div>';
    include 'includes/footer.php';
    exit;
}

// Load the product from the database
$stmt = db()->prepare('SELECT * FROM products WHERE product_id = ? LIMIT 1');
$stmt->execute([$id]);
$product = $stmt->fetch();

// If the product doesn't exist, show an error
if (!$product) {
    echo '<div class="alert alert-danger">Product not found. <a href="products.php">Go back to shop</a></div>';
    include 'includes/footer.php';
    exit;
}
?>

<!-- Breadcrumb navigation -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="products.php">Shop</a></li>
        <li class="breadcrumb-item active"><?= htmlspecialchars($product['product_name']) ?></li>
    </ol>
</nav>

<div class="row">
    <!-- Product image -->
    <div class="col-md-4 text-center">
        <div class="card p-2">
            <?php if (!empty($product['image'])): ?>
                <img src="assets/images/products/<?= htmlspecialchars($product['image']) ?>"
                     alt="<?= htmlspecialchars($product['product_name']) ?>"
                     style="width:100%;max-height:320px;object-fit:contain;background:#f8f8f8;border-radius:6px;">
            <?php else: ?>
                <span style="font-size:8rem">🛍️</span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Product details -->
    <div class="col-md-8">
        <h2><?= htmlspecialchars($product['product_name']) ?></h2>
        <span class="badge bg-secondary mb-2"><?= htmlspecialchars($product['category']) ?></span>
        <h3 class="text-primary mt-2">$<?= number_format($product['price'], 2) ?></h3>
        <p class="text-muted">In stock: <?= $product['stock'] ?></p>

        <?php if ($product['description']): ?>
            <p><?= htmlspecialchars($product['description']) ?></p>
        <?php endif; ?>

        <?php if ($product['stock'] > 0): ?>
            <!-- Add to Cart form -->
            <form onsubmit="handleAddToCart(event)">
                <div class="d-flex gap-3 align-items-center mb-3">
                    <label class="form-label mb-0">Qty:</label>
                    <input type="number" id="qty-input" class="form-control"
                           style="width:80px" value="1" min="1" max="<?= $product['stock'] ?>">
                </div>
                <button type="submit" class="btn btn-primary">Add to Cart</button>
                <a href="products.php" class="btn btn-secondary ms-2">Back to Shop</a>
            </form>
            <div id="add-msg" class="mt-3"></div>
        <?php else: ?>
            <div class="alert alert-warning">This product is currently out of stock.</div>
            <a href="products.php" class="btn btn-secondary">Back to Shop</a>
        <?php endif; ?>
    </div>
</div>

<script>
// Product data passed from PHP to JavaScript for cart use
var PRODUCT_ID    = <?= $product['product_id'] ?>;
var PRODUCT_NAME  = <?= json_encode($product['product_name']) ?>;
var PRODUCT_PRICE = <?= $product['price'] ?>;

function handleAddToCart(e) {
    e.preventDefault();
    var qty = parseInt(document.getElementById('qty-input').value) || 1;
    // addToCart is defined in main.js
    addToCart(PRODUCT_ID, PRODUCT_NAME, PRODUCT_PRICE, qty);
    document.getElementById('add-msg').innerHTML =
        '<div class="alert alert-success">Added to cart! <a href="cart.php">View Cart</a></div>';
}
</script>

<?php include 'includes/footer.php'; ?>
