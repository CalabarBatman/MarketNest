<?php
/**
 * MarketNest — Site Header (included on every customer page)
 */

require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/settings.php';
$siteName = getSetting('site_name', 'MarketNest');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(($pageTitle ?? 'Home') . ' - ' . $siteName) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/marketnest/assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="/marketnest/index.php">🛒 <?= htmlspecialchars($siteName) ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">

            <!-- Left side links -->
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= ($activeNav ?? '') === 'home' ? 'active' : '' ?>"
                       href="/marketnest/index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($activeNav ?? '') === 'products' ? 'active' : '' ?>"
                       href="/marketnest/products.php">Shop</a>
                </li>
                <?php if (isLoggedIn()): ?>
                <li class="nav-item">
                    <a class="nav-link <?= ($activeNav ?? '') === 'orders' ? 'active' : '' ?>"
                       href="/marketnest/order-history.php">My Orders</a>
                </li>
                <?php endif; ?>
            </ul>

            <!-- Right side: cart + login/user info -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="/marketnest/cart.php">
                        🛒 Cart <span class="badge bg-warning text-dark" id="cart-count">0</span>
                    </a>
                </li>

                <?php if (isLoggedIn()): ?>
                    <!-- Show username and logout when logged in -->
                    <li class="nav-item">
                        <a class="nav-link" href="/marketnest/profile.php">
                            👤 <?= htmlspecialchars($_SESSION['user_name']) ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/marketnest/actions/auth/logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <!-- Show login/register when not logged in -->
                    <li class="nav-item">
                        <a class="nav-link" href="/marketnest/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/marketnest/register.php">Register</a>
                    </li>
                <?php endif; ?>
            </ul>

        </div>
    </div>
</nav>

<main class="container my-4">
