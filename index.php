<?php
/**
 * MarketNest — Home Page
 * Shows featured products loaded from the database.
 */

$pageTitle = 'Home';
$activeNav = 'home';
include 'includes/header.php';

// Load 4 featured products from the database
$stmt = db()->query('SELECT * FROM products ORDER BY product_id ASC LIMIT 4');
$featuredProducts = $stmt->fetchAll(); // fetchAll() returns an array of rows

// Load categories from the database
$catStmt = db()->query('SELECT CategoryType FROM category ORDER BY CategoryID');
$categories = $catStmt->fetchAll();
?>

<!-- Hero Section -->
<div class="hero-section">
    <h1>Welcome to MarketNest</h1>
    <p class="lead">Your one-stop online marketplace</p>
    <a href="products.php" class="btn btn-light btn-lg">Shop Now</a>
</div>

<!-- Categories -->
<h2 class="mb-3">Shop by Category</h2>
<div class="row mb-4">
    <?php
    // Emoji icons for each category
    $catEmojis = [
        'Electronics' => '⚡',
        'Clothing'    => '👕',
        'Books'       => '📚',
        'Home'        => '🏠',
        'Sports'      => '🏃',
    ];
    foreach ($categories as $cat):
        $emoji = $catEmojis[$cat['CategoryType']] ?? '🛍️';
    ?>
    <div class="col-md-2 col-4 mb-3 text-center">
        <a href="products.php?cat=<?= urlencode($cat['CategoryType']) ?>" class="text-decoration-none">
            <div class="card p-3">
                <span style="font-size:2rem"><?= $emoji ?></span>
                <small><?= htmlspecialchars($cat['CategoryType']) ?></small>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>

<!-- Featured Products — loaded from database -->
<h2 class="mb-3">Featured Products</h2>
<div class="row">
    <?php foreach ($featuredProducts as $p): ?>
    <div class="col-md-3 col-sm-6 mb-4">
        <div class="product-card">
            <?php if (!empty($p['image'])): ?>
            <img src="assets/images/products/<?= htmlspecialchars($p['image']) ?>"
                 alt="<?= htmlspecialchars($p['product_name']) ?>"
                 style="width:100%;height:160px;object-fit:contain;background:#f8f8f8;border-radius:6px;margin-bottom:10px;">
            <?php else: ?>
            <span class="product-emoji">🛍️</span>
            <?php endif; ?>
            <h6><?= htmlspecialchars($p['product_name']) ?></h6>
            <span class="badge bg-secondary mb-2"><?= htmlspecialchars($p['category']) ?></span><br>
            <span class="product-price">$<?= number_format($p['price'], 2) ?></span><br>
            <span class="text-muted small">In stock: <?= $p['stock'] ?></span><br><br>
            <a href="product-detail.php?id=<?= $p['product_id'] ?>" class="btn btn-primary btn-sm">View Details</a>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="text-center mt-3">
    <a href="products.php" class="btn btn-primary">View All Products</a>
</div>

<?php include 'includes/footer.php'; ?>
