<?php
/**
 * MarketNest — Password Reset: Save the New Password
 * Checks the token from the reset link, then saves the new password hash.
 * Saving the new hash automatically makes the old link (and any
 * remember-me cookies) stop working.
 */

require_once '../../config/db.php';
require_once '../../config/reset.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../reset-password.php');
    exit;
}

$token    = $_POST['token'] ?? '';
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';

$user = verifyResetToken($token);
if (!$user) {
    header('Location: ../../reset-password.php?error=' . urlencode('This reset link is invalid or has expired. Please request a new one.'));
    exit;
}

$back = '../../reset-password.php?token=' . urlencode($token) . '&error=';

if (strlen($password) < 8) {
    header('Location: ' . $back . urlencode('Password must be at least 8 characters.'));
    exit;
}
if ($password !== $confirm) {
    header('Location: ' . $back . urlencode('Passwords do not match.'));
    exit;
}

$stmt = db()->prepare('UPDATE user SET password = ? WHERE UserID = ?');
$stmt->execute([password_hash($password, PASSWORD_DEFAULT), $user['UserID']]);

header('Location: ../../login.php?success=' . urlencode('Your password has been reset. Please log in.'));
exit;
