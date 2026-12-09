<?php
/**
 * MarketNest — Admin: Inventory
 * Loads stock levels from the inventory table (JOINed with products).
 * Admin can update quantities in bulk or export a CSV.
 */

$pageTitle = 'Inventory';
$activeNav = 'inventory';
include '../includes/admin_header.php';

$pdo = db();

// Join inventory with products to get product names alongside stock levels
$inventory = $pdo->query(
    'SELECT i.inventory_id, i.product_id, i.stock,
            p.product_name
     FROM inventory i
     JOIN products p ON i.product_id = p.product_id
     ORDER BY p.product_name ASC'
)->fetchAll();

// Count how many items are low (10 or fewer)
$lowCount = 0;
foreach ($inventory as $item) {
    if ($item['stock'] <= 10) $lowCount++;
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Inventory</h2>
    <div class="d-flex gap-2">
        <!-- Export sends a CSV download -->
        <form method="POST" action="../actions/admin/inventory-export.php" class="d-inline">
            <button type="submit" class="btn btn-secondary">Export CSV</button>
        </form>
    </div>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
<?php endif; ?>

<!-- Low stock warning banner -->
<?php if ($lowCount > 0): ?>
    <div class="alert alert-warning">
        ⚠️ <strong><?= $lowCount ?> product(s)</strong> are running low on stock (10 or fewer units).
    </div>
<?php endif; ?>

<!-- Bulk update form: all rows in one form, one submit saves all -->
<div class="card p-3">
    <form method="POST" action="../actions/admin/inventory-bulk.php">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Current Stock</th>
                        <th>Status</th>
                        <th>New Qty</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($inventory)): ?>
                    <tr><td colspan="5" class="text-muted text-center">No inventory records found.</td></tr>
                    <?php else: ?>
                    <?php foreach ($inventory as $item): ?>
                    <tr>
                        <td><?= $item['product_id'] ?></td>
                        <td><?= htmlspecialchars($item['product_name']) ?></td>
                        <td><?= $item['stock'] ?></td>
                        <td>
                            <?php if ($item['stock'] <= 10): ?>
                                <span class="badge bg-danger">Low Stock</span>
                            <?php elseif ($item['stock'] <= 30): ?>
                                <span class="badge bg-warning text-dark">Medium</span>
                            <?php else: ?>
                                <span class="badge bg-success">In Stock</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <!-- Hidden field links this input to the right product -->
                            <input type="hidden" name="product_id[]" value="<?= $item['product_id'] ?>">
                            <input type="number" name="stock[]"
                                   class="form-control form-control-sm"
                                   style="width:90px"
                                   value="<?= $item['stock'] ?>"
                                   min="0" required>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <button type="submit" class="btn btn-primary mt-2">Save All Changes</button>
    </form>
</div>

<?php include '../includes/admin_footer.php'; ?>
