<?php
/**
 * MarketNest — Profile Page
 * Shows the logged-in user's information and lets them update it.
 */

$pageTitle = 'My Profile';
$activeNav = 'profile';
include 'includes/header.php';

// Must be logged in
requireLogin();

// Load the user's current data from the database
$stmt = db()->prepare('SELECT * FROM user WHERE UserID = ? LIMIT 1');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Load saved addresses
$addrStmt = db()->prepare('SELECT * FROM addresses WHERE UserID = ? ORDER BY CreatedAt DESC');
$addrStmt->execute([$_SESSION['user_id']]);
$addresses = $addrStmt->fetchAll();
?>

<h2 class="mb-4">My Profile</h2>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
<?php endif; ?>

<div class="row">

    <!-- Update personal info -->
    <div class="col-md-6 mb-4">
        <div class="card p-4">
            <h5>Personal Information</h5>
            <form method="POST" action="actions/profile/update.php">
                <div class="mb-3">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name" class="form-control"
                           value="<?= htmlspecialchars($user['Fname'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name" class="form-control"
                           value="<?= htmlspecialchars($user['Lname'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="<?= htmlspecialchars($user['EmailAddress'] ?? '') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control"
                           value="<?= htmlspecialchars($user['PhoneNumber'] ?? '') ?>" placeholder="(555) 123-4567">
                </div>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
        </div>
    </div>

    <!-- Change password -->
    <div class="col-md-6 mb-4">
        <div class="card p-4">
            <h5>Change Password</h5>
            <form method="POST" action="actions/profile/change-password.php">
                <div class="mb-3">
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="new_password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-warning">Update Password</button>
            </form>
        </div>
    </div>

    <!-- Add a new address -->
    <div class="col-md-6 mb-4">
        <div class="card p-4">
            <h5>Add Shipping Address</h5>
            <form method="POST" action="actions/profile/add-address.php">
                <div class="mb-3">
                    <label class="form-label">Street Address</label>
                    <input type="text" name="street" class="form-control" required placeholder="123 Main St">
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
                <button type="submit" class="btn btn-secondary">Save Address</button>
            </form>
        </div>
    </div>

    <!-- Show saved addresses -->
    <?php if (!empty($addresses)): ?>
    <div class="col-md-6 mb-4">
        <div class="card p-4">
            <h5>Saved Addresses</h5>
            <?php foreach ($addresses as $addr): ?>
            <div class="border rounded p-2 mb-2">
                📍 <?= htmlspecialchars($addr['street']) ?>,
                   <?= htmlspecialchars($addr['city']) ?>,
                   <?= htmlspecialchars($addr['postal_code']) ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>
