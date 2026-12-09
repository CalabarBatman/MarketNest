<?php
/**
 * MarketNest — Shop / Products Page
 * Loads products from the database with filtering and sorting.
 */

$pageTitle = 'Shop All Products';
$activeNav = 'products';
include 'includes/header.php';

// Get filter values from the URL (?cat=Electronics&sort=price_asc etc.)
$cat  = $_GET['cat']  ?? '';
$q    = $_GET['q']    ?? '';
$sort = $_GET['sort'] ?? '';
$min  = (float)($_GET['min'] ?? 0);
$max  = (float)($_GET['max'] ?? 0);

// Build the SQL query dynamically based on filters
// We start with a base query and add WHERE conditions
$sql    = 'SELECT * FROM products WHERE 1=1';  // "1=1" so we can always append AND
$params = [];

// Filter by category if one was selected
if ($cat !== '') {
    $sql .= ' AND category = ?';
    $params[] = $cat;
}

// Filter by search term if one was typed
if ($q !== '') {
    $sql .= ' AND product_name LIKE ?';
    $params[] = '%' . $q . '%';  // % is a wildcard in SQL LIKE
}

// Filter by minimum price
if ($min > 0) {
    $sql .= ' AND price >= ?';
    $params[] = $min;
}

// Filter by maximum price
if ($max > 0) {
    $sql .= ' AND price <= ?';
    $params[] = $max;
}

// Sort order
if ($sort === 'price_asc') {
    $sql .= ' ORDER BY price ASC';
} elseif ($sort === 'price_desc') {
    $sql .= ' ORDER BY price DESC';
} else {
    $sql .= ' ORDER BY product_id ASC';
}

// Run the query and fetch all matching products
$stmt = db()->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get all categories for the sidebar filter
$catStmt = db()->query('SELECT CategoryType FROM category ORDER BY CategoryID');
$categories = $catStmt->fetchAll();
?>

<h2 class="mb-4">
    <?php if ($cat): ?>
        <?= htmlspecialchars($cat) ?> Products
    <?php elseif ($q): ?>
        Search results for "<?= htmlspecialchars($q) ?>"
    <?php else: ?>
        All Products
    <?php endif; ?>
</h2>

<div class="row">

    <!-- Filter sidebar -->
    <div class="col-md-3">
        <div class="card p-3 mb-4">
            <h5>Filter</h5>
            <form method="GET" action="products.php">

                <label class="form-label fw-bold">Category</label>
                <!-- Show one radio button for each category -->
                <?php foreach ($categories as $c): ?>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="cat"
                           value="<?= htmlspecialchars($c['CategoryType']) ?>"
                           id="cat-<?= $c['CategoryType'] ?>"
                           <?= $cat === $c['CategoryType'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="cat-<?= $c['CategoryType'] ?>">
                        <?= htmlspecialchars($c['CategoryType']) ?>
                    </label>
                </div>
                <?php endforeach; ?>

                <hr>
                <label class="form-label fw-bold">Price Range</label>
                <div class="d-flex gap-2">
                    <input type="number" name="min" class="form-control form-control-sm" placeholder="Min"
                           value="<?= $min > 0 ? $min : '' ?>">
                    <input type="number" name="max" class="form-control form-control-sm" placeholder="Max"
                           value="<?= $max > 0 ? $max : '' ?>">
                </div>

                <hr>
                <label class="form-label fw-bold">Sort By</label>
                <select name="sort" class="form-select form-select-sm">
                    <option value="">Default</option>
                    <option value="price_asc"  <?= $sort === 'price_asc'  ? 'selected' : '' ?>>Price: Low to High</option>
                    <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                </select>

                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Apply</button>
                    <a href="products.php" class="btn btn-secondary btn-sm">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Product grid -->
    <div class="col-md-9">
        <?php if (empty($products)): ?>
            <div class="alert alert-info">
                No products found. <a href="products.php">Clear filters</a>
            </div>
        <?php else: ?>
        <div class="row">
            <?php foreach ($products as $p): ?>
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="product-card">
                    <?php if (!empty($p['image'])): ?>
                    <img src="assets/images/products/<?= htmlspecialchars($p['image']) ?>"
                         alt="<?= htmlspecialchars($p['product_name']) ?>"
                         style="width:100%;height:180px;object-fit:contain;background:#f8f8f8;border-radius:6px;margin-bottom:10px;">
                    <?php else: ?>
                    <span class="product-emoji">🛍️</span>
                    <?php endif; ?>
                    <h6><?= htmlspecialchars($p['product_name']) ?></h6>
                    <span class="badge bg-secondary mb-2"><?= htmlspecialchars($p['category']) ?></span><br>
                    <span class="product-price">$<?= number_format($p['price'], 2) ?></span><br>
                    <span class="text-muted small">In stock: <?= $p['stock'] ?></span><br><br>
                    <a href="product-detail.php?id=<?= $p['product_id'] ?>"
                       class="btn btn-primary btn-sm">View Details</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

</div>

<?php include 'includes/footer.php'; ?>
