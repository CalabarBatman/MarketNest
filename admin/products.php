<?php
/**
 * MarketNest — Admin: Manage Products
 * Loads all products from the database with their stock level from inventory.
 */

$pageTitle = 'Manage Products';
$activeNav = 'products';
include '../includes/admin_header.php';

$pdo = db();

// Load all products — stock lives directly on the products table
$products = $pdo->query(
    'SELECT product_id, product_name, category, price, stock, description
     FROM products
     ORDER BY product_id ASC'
)->fetchAll();

// Load categories for the Add Product dropdown (table: category, column: CategoryType)
$categories = $pdo->query('SELECT CategoryID, CategoryType FROM category ORDER BY CategoryType ASC')->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Products</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">+ Add Product</button>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
<?php endif; ?>
<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                <tr><td colspan="6" class="text-muted text-center">No products found.</td></tr>
                <?php else: ?>
                <?php foreach ($products as $p): ?>
                <tr>
                    <td><?= $p['product_id'] ?></td>
                    <td><?= htmlspecialchars($p['product_name']) ?></td>
                    <td><?= htmlspecialchars($p['category'] ?? '—') ?></td>
                    <td>$<?= number_format($p['price'], 2) ?></td>
                    <td>
                        <!-- Red badge if 10 or fewer, green if more -->
                        <?php if ($p['stock'] <= 10): ?>
                            <span class="badge bg-danger"><?= $p['stock'] ?></span>
                        <?php else: ?>
                            <span class="badge bg-success"><?= $p['stock'] ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <!-- Edit button opens a modal pre-filled with this product's data -->
                        <button class="btn btn-sm btn-warning"
                                data-bs-toggle="modal"
                                data-bs-target="#editModal"
                                data-id="<?= $p['product_id'] ?>"
                                data-name="<?= htmlspecialchars($p['product_name'], ENT_QUOTES) ?>"
                                data-price="<?= $p['price'] ?>"
                                data-desc="<?= htmlspecialchars($p['description'] ?? '', ENT_QUOTES) ?>"
                                data-stock="<?= $p['stock'] ?>">
                            Edit
                        </button>
                        <!-- Delete posts a hidden form to the delete action -->
                        <form method="POST" action="../actions/admin/product-delete.php" class="d-inline"
                              onsubmit="return confirm('Delete this product permanently?')">
                            <input type="hidden" name="id" value="<?= $p['product_id'] ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ===== Add Product Modal ===== -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="../actions/admin/product-add.php">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat['CategoryType']) ?>"><?= htmlspecialchars($cat['CategoryType']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price ($)</label>
                            <input type="number" name="price" class="form-control" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stock Qty</label>
                            <input type="number" name="stock" class="form-control" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ===== Edit Product Modal ===== -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="../actions/admin/product-update.php">
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit-id">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" id="edit-name" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price ($)</label>
                            <input type="number" name="price" id="edit-price" class="form-control" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stock Qty</label>
                            <input type="number" name="stock" id="edit-stock" class="form-control" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="edit-desc" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// When the Edit modal opens, copy data-* from the clicked button into the form fields
document.getElementById('editModal').addEventListener('show.bs.modal', function (e) {
    var btn = e.relatedTarget; // the button that triggered the modal
    document.getElementById('edit-id').value    = btn.dataset.id;
    document.getElementById('edit-name').value  = btn.dataset.name;
    document.getElementById('edit-price').value = btn.dataset.price;
    document.getElementById('edit-stock').value = btn.dataset.stock;
    document.getElementById('edit-desc').value  = btn.dataset.desc;
});
</script>

<?php include '../includes/admin_footer.php'; ?>
