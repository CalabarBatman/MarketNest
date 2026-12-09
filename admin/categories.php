<?php
/**
 * MarketNest — Admin: Manage Categories
 * Lists the category table and lets the admin add, rename and delete categories.
 * Categories appear on the home page, the shop filter and the product form.
 */

$pageTitle = 'Manage Categories';
$activeNav = 'categories';
include '../includes/admin_header.php';

// Count how many products use each category (products.category stores the name)
$categories = db()->query(
    'SELECT c.CategoryID, c.CategoryType, c.CreatedAt, c.CreatedBy,
            (SELECT COUNT(*) FROM products p WHERE p.category = c.CategoryType) AS product_count
     FROM category c
     ORDER BY c.CategoryID ASC'
)->fetchAll();
?>

<h2 class="mb-4">Categories</h2>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
<?php endif; ?>
<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div class="card p-3 mb-4">
    <h5 class="mb-3">Add a Category</h5>
    <form method="POST" action="../actions/admin/category-save.php" class="row g-2">
        <div class="col-md-8">
            <input type="text" name="name" class="form-control" maxlength="50" placeholder="e.g. Toys" required>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-success w-100">Add Category</button>
        </div>
    </form>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Products</th>
                    <th>Created</th>
                    <th>Created By</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categories)): ?>
                <tr><td colspan="6" class="text-muted text-center">No categories yet.</td></tr>
                <?php else: ?>
                <?php foreach ($categories as $c): ?>
                <tr>
                    <td><?= $c['CategoryID'] ?></td>
                    <td>
                        <!-- Rename form -->
                        <form method="POST" action="../actions/admin/category-save.php" class="d-flex gap-1">
                            <input type="hidden" name="id" value="<?= $c['CategoryID'] ?>">
                            <input type="text" name="name" class="form-control form-control-sm" maxlength="50" required
                                   value="<?= htmlspecialchars($c['CategoryType'] ?? '') ?>">
                            <button type="submit" class="btn btn-sm btn-outline-primary">Rename</button>
                        </form>
                    </td>
                    <td><?= (int)$c['product_count'] ?></td>
                    <td class="small text-muted"><?= htmlspecialchars($c['CreatedAt']) ?></td>
                    <td class="small text-muted"><?= htmlspecialchars($c['CreatedBy']) ?></td>
                    <td>
                        <?php if ((int)$c['product_count'] === 0): ?>
                        <form method="POST" action="../actions/admin/category-delete.php"
                              onsubmit="return confirm('Delete this category?')">
                            <input type="hidden" name="id" value="<?= $c['CategoryID'] ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                        <?php else: ?>
                        <span class="small text-muted">In use</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <p class="small text-muted mb-0">A category can only be deleted when no products use it. Renaming a category also updates its products.</p>
</div>

<?php include '../includes/admin_footer.php'; ?>
