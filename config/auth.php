<?php
/**
 * MarketNest — Auth Helper
 * This file manages login sessions.
 * Include it at the top of any page that needs to know who is logged in.
 */

// session_start() lets PHP remember data between pages (like who is logged in)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Returns true if a customer is currently logged in.
 */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

/**
 * Returns true if an admin is currently logged in.
 */
function isAdminLoggedIn(): bool {
    return isset($_SESSION['admin_id']);
}

/**
 * If the customer is NOT logged in, send them to the login page.
 * Use this at the top of pages that require login (e.g. checkout, profile).
 */
function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: /marketnest/login.php?error=Please+log+in+first');
        exit;
    }
}

/**
 * If the admin is NOT logged in, send them to the admin login page.
 * Use this at the top of admin pages.
 */
function requireAdmin(): void {
    if (!isAdminLoggedIn()) {
        header('Location: /marketnest/admin/login.php?error=Admin+login+required');
        exit;
    }
}
