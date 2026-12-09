<?php
/**
 * MarketNest — Admin Login Action
 */

require_once '../../config/db.php';
require_once '../../config/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../admin/login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    header('Location: ../../admin/login.php?error=Please+fill+in+all+fields');
    exit;
}

// Look up the admin by username
$stmt = db()->prepare('SELECT * FROM admins WHERE username = ? LIMIT 1');
$stmt->execute([$username]);
$admin = $stmt->fetch();

// Verify the password
if (!$admin || !password_verify($password, $admin['password'])) {
    header('Location: ../../admin/login.php?error=Invalid+username+or+password');
    exit;
}

// Save admin info in session
$_SESSION['admin_id']       = $admin['admin_id'];
$_SESSION['admin_username'] = $admin['username'];

header('Location: ../../admin/dashboard.php');
exit;
