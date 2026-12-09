<?php
/**
 * MarketNest — Admin: Site Settings
 * Lists every row in the admin_settings table and lets the admin
 * edit values or add new settings. The site name and contact email
 * set here are shown on the customer-facing pages.
 */

$pageTitle = 'Site Settings';
$activeNav = 'settings';
include '../includes/admin_header.php';

$settings = db()->query(
    'SELECT setting_id, setting_key, setting_value, CreatedAt, CreatedBy
     FROM admin_settings
     ORDER BY setting_id ASC'
)->fetchAll();
?>

<h2 class="mb-4">Site Settings</h2>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
<?php endif; ?>
<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div class="card p-3 mb-4">
    <h5 class="mb-3">Current Settings</h5>
    <form method="POST" action="../actions/admin/settings-update.php">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Setting</th>
                        <th>Value</th>
                        <th>Created</th>
                        <th>Created By</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($settings)): ?>
                    <tr><td colspan="5" class="text-muted text-center">No settings yet.</td></tr>
                    <?php else: ?>
                    <?php foreach ($settings as $s): ?>
                    <tr>
                        <td><?= $s['setting_id'] ?></td>
                        <td><code><?= htmlspecialchars($s['setting_key']) ?></code></td>
                        <td>
                            <input type="text" class="form-control form-control-sm"
                                   name="settings[<?= htmlspecialchars($s['setting_key']) ?>]"
                                   value="<?= htmlspecialchars($s['setting_value'] ?? '') ?>">
                        </td>
                        <td class="small text-muted"><?= htmlspecialchars($s['CreatedAt']) ?></td>
                        <td class="small text-muted"><?= htmlspecialchars($s['CreatedBy']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
    <p class="small text-muted mt-3 mb-0">
        <code>site_name</code> appears in the store's navbar and page titles,
        and <code>contact_email</code> appears in the store's footer.
    </p>
</div>

<div class="card p-3">
    <h5 class="mb-3">Add a New Setting</h5>
    <form method="POST" action="../actions/admin/settings-add.php" class="row g-2">
        <div class="col-md-4">
            <input type="text" name="setting_key" class="form-control" placeholder="Key, e.g. store_phone"
                   pattern="[a-z0-9_]+" title="Lowercase letters, numbers and underscores only" required>
        </div>
        <div class="col-md-6">
            <input type="text" name="setting_value" class="form-control" placeholder="Value">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-success w-100">Add</button>
        </div>
    </form>
</div>

<?php include '../includes/admin_footer.php'; ?>
