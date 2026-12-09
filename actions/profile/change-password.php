<?php
/**
 * MarketNest — Profile Action: Change Password
 * Verifies the current password, then stores a new bcrypt hash.
 */

require_once '../../config/auth.php';
require_once '../../config/db.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /marketnest/profile.php');
    exit;
}

$userId      = $_SESSION['user_id'];
$current     = $_POST['current_password'] ?? '';
$newPass     = $_POST['new_password']     ?? '';
$confirmPass = $_POST['confirm_password'] ?? '';

// New passwords must match
if ($newPass !== $confirmPass) {
    header('Location: /marketnest/profile.php?error=New+passwords+do+not+match');
    exit;
}

if (strlen($newPass) < 8) {
    header('Location: /marketnest/profile.php?error=Password+must+be+at+least+8+characters');
    exit;
}

$pdo = db();

// Fetch the stored hash to verify the current password
$stmt = $pdo->prepare('SELECT password FROM user WHERE UserID = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user || !password_verify($current, $user['password'])) {
    header('Location: /marketnest/profile.php?error=Current+password+is+incorrect');
    exit;
}

// Hash the new password and save it
$newHash = password_hash($newPass, PASSWORD_DEFAULT);
$update  = $pdo->prepare('UPDATE user SET password = ? WHERE UserID = ?');
$update->execute([$newHash, $userId]);

header('Location: /marketnest/profile.php?success=Password+changed+successfully');
exit;
