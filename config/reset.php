<?php
/**
 * MarketNest — Password Reset Tokens
 * A reset link contains a signed token: userId | expiry | signature.
 * The signature includes the user's current password hash, so the link
 * stops working as soon as the password is changed (one-time use),
 * and it expires after 1 hour. No extra database table is needed.
 */

require_once __DIR__ . '/auth.php';

define('MN_RESET_MINUTES', 60);

function base64url_encode(string $data): string {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64url_decode(string $data): string {
    return (string)base64_decode(strtr($data, '-_', '+/'));
}

function resetSignature(int $userId, int $expires, string $passwordHash): string {
    return hash_hmac('sha256', 'reset|' . $userId . '|' . $expires . '|' . $passwordHash, MN_COOKIE_SECRET);
}

/**
 * Creates a reset token for a user.
 */
function createResetToken(int $userId, string $passwordHash): string {
    $expires = time() + MN_RESET_MINUTES * 60;
    return base64url_encode($userId . '|' . $expires . '|' . resetSignature($userId, $expires, $passwordHash));
}

/**
 * Checks a reset token. Returns the user row if valid, or null if not.
 */
function verifyResetToken(string $token): ?array {
    $parts = explode('|', base64url_decode($token));
    if (count($parts) !== 3) {
        return null;
    }
    [$userId, $expires, $signature] = $parts;
    $userId  = (int)$userId;
    $expires = (int)$expires;
    if ($userId <= 0 || $expires < time()) {
        return null;
    }

    $stmt = db()->prepare('SELECT UserID, Fname, EmailAddress, password FROM user WHERE UserID = ? LIMIT 1');
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    if (!$user || !hash_equals(resetSignature($userId, $expires, (string)$user['password']), $signature)) {
        return null;
    }
    return $user;
}
