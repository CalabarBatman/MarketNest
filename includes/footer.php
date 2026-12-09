
</main>

<footer class="bg-dark text-white py-4 mt-5">
    <div class="container text-center">
        <p class="mb-1">&copy; <?= date('Y') ?> <?= htmlspecialchars(getSetting('site_name', 'MarketNest')) ?>. All rights reserved.</p>
        <?php if (getSetting('contact_email') !== ''): ?>
        <p class="mb-1 small">Contact: <?= htmlspecialchars(getSetting('contact_email')) ?></p>
        <?php endif; ?>
        <p class="mb-0 small">
            <a href="index.php" class="text-white-50">Home</a> &middot;
            <a href="products.php" class="text-white-50">Shop</a> &middot;
            <a href="cart.php" class="text-white-50">Cart</a> &middot;
            <a href="profile.php" class="text-white-50">Profile</a>
        </p>
    </div>
</footer>

<?php
// Pass the login state and the cart saved in the database to main.js
$serverCart = [];
if (isLoggedIn()) {
    $cartStmt = db()->prepare(
        'SELECT c.product_id AS id, p.product_name AS name, p.price, c.quantity AS qty
         FROM cart c JOIN products p ON c.product_id = p.product_id
         WHERE c.UserID = ? ORDER BY c.cart_id'
    );
    $cartStmt->execute([$_SESSION['user_id']]);
    foreach ($cartStmt->fetchAll() as $row) {
        $serverCart[] = [
            'id'    => (int)$row['id'],
            'name'  => $row['name'],
            'price' => (float)$row['price'],
            'qty'   => (int)$row['qty'],
        ];
    }
}
?>
<script>
var MN_USER_ID     = <?= isLoggedIn() ? (int)$_SESSION['user_id'] : 'null' ?>;
var MN_SERVER_CART = <?= json_encode($serverCart, JSON_HEX_TAG | JSON_HEX_AMP) ?>;
var MN_SYNC_URL    = '/marketnest/actions/cart/sync.php';
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
