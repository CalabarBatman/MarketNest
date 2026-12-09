<?php
/**
 * MarketNest — Auth Helper
 * This file manages login sessions and the "Remember me" cookie.
 * Include it at the top of any page that needs to know who is logged in.
 */

require_once __DIR__ . '/db.php';

// Secret key used to sign the remember-me cookie so it cannot be forged.
// Change this to your own random string before deploying.
define('MN_COOKIE_SECRET', 'change-this-to-a-long-random-string-8f3k2j9x');
define('MN_REMEMBER_COOKIE', 'mn_remember');
define('MN_REMEMBER_DAYS', 30);

// session_start() lets PHP remember data between pages (like who is logged in)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Builds the signature for a remember-me cookie.
 * The user's password hash is part of the signature, so changing the
 * password automatically invalidates any old remember-me cookies.
 */
function rememberSignature(int $userId, int $expires, string $passwordHash): string {
    return hash_hmac('sha256', $userId . '|' . $expires . '|' . $passwordHash, MN_COOKIE_SECRET);
}

/**
 * Sets the remember-me cookie for a user (called after a successful login).
 * Cookie format: userId|expiryTimestamp|signature
 */
function setRememberCookie(int $userId, string $passwordHash): void {
    $expires = time() + (MN_REMEMBER_DAYS * 24 * 60 * 60);
    $value   = $userId . '|' . $expires . '|' . rememberSignature($userId, $expires, $passwordHash);
    setcookie(MN_REMEMBER_COOKIE, $value, [
        'expires'  => $expires,
        'path'     => '/',
        'httponly' => true,   // JavaScript cannot read it
        'samesite' => 'Lax',
    ]);
}

/**
 * Deletes the remember-me cookie (called on logout or if the cookie is invalid).
 */
function clearRememberCookie(): void {
    setcookie(MN_REMEMBER_COOKIE, '', ['expires' => time() - 3600, 'path' => '/']);
    unset($_COOKIE[MN_REMEMBER_COOKIE]);
}

/**
 * If there is no active session but a valid remember-me cookie exists,
 * log the customer back in automatically.
 */
function restoreFromRememberCookie(): void {
    if (isset($_SESSION['user_id']) || empty($_COOKIE[MN_REMEMBER_COOKIE])) {
        return;
    }

    $parts = explode('|', $_COOKIE[MN_REMEMBER_COOKIE]);
    if (count($parts) !== 3) {
        clearRememberCookie();
        return;
    }
    [$userId, $expires, $signature] = $parts;
    $userId  = (int)$userId;
    $expires = (int)$expires;

    if ($userId <= 0 || $expires < time()) {
        clearRememberCookie();
        return;
    }

    try {
        $stmt = db()->prepare('SELECT UserID, Fname, EmailAddress, password FROM user WHERE UserID = ? LIMIT 1');
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
    } catch (PDOException $e) {
        return;
    }

    // hash_equals() compares safely without leaking timing information
    if (!$user || !hash_equals(rememberSignature($userId, $expires, (string)$user['password']), $signature)) {
        clearRememberCookie();
        return;
    }

    session_regenerate_id(true);
    $_SESSION['user_id']    = $user['UserID'];
    $_SESSION['user_name']  = $user['Fname'];
    $_SESSION['user_email'] = $user['EmailAddress'];
}

restoreFromRememberCookie();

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
