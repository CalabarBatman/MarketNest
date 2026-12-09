<?php
/**
 * MarketNest — Admin Header
 * Included at the top of every admin page.
 * Also checks that the admin is logged in.
 */

require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/settings.php';

// If not logged in as admin, redirect to admin login page
requireAdmin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Admin') ?> - <?= htmlspecialchars(getSetting('site_name', 'MarketNest')) ?> Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/marketnest/assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="/marketnest/admin/dashboard.php">⚙️ <?= htmlspecialchars(getSetting('site_name', 'MarketNest')) ?> Admin</a>
        <div class="d-flex align-items-center gap-3">
            <span class="text-light small">👤 <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?></span>
            <a href="/marketnest/actions/admin/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            <a href="/marketnest/index.php" class="btn btn-outline-secondary btn-sm">← View Site</a>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar navigation -->
        <div class="col-md-2 p-0">
            <div class="admin-sidebar">
                <div class="sidebar-title">Menu</div>
                <a href="/marketnest/admin/dashboard.php"
                   class="<?= ($activeNav ?? '') === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
                <a href="/marketnest/admin/products.php"
                   class="<?= ($activeNav ?? '') === 'products' ? 'active' : '' ?>">Products</a>
                <a href="/marketnest/admin/categories.php"
                   class="<?= ($activeNav ?? '') === 'categories' ? 'active' : '' ?>">Categories</a>
                <a href="/marketnest/admin/orders.php"
                   class="<?= ($activeNav ?? '') === 'orders' ? 'active' : '' ?>">Orders</a>
                <a href="/marketnest/admin/inventory.php"
                   class="<?= ($activeNav ?? '') === 'inventory' ? 'active' : '' ?>">Inventory</a>
                <a href="/marketnest/admin/settings.php"
                   class="<?= ($activeNav ?? '') === 'settings' ? 'active' : '' ?>">Settings</a>
            </div>
        </div>

        <!-- Main content area -->
        <div class="col-md-10 p-4">
