<?php
/**
 * MarketNest — Login Action
 * This runs when the user submits the login form.
 * It checks their email and password, then starts a session.
 */

require_once '../../config/db.php';
require_once '../../config/auth.php';

// Only allow POST requests (from the form)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../login.php');
    exit;
}

// Get the email and password from the form
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Basic check: make sure both fields are filled in
if (empty($email) || empty($password)) {
    header('Location: ../../login.php?error=Please+fill+in+all+fields');
    exit;
}

// Look up the user in the database by email
// Prepared statement prevents SQL injection attacks
$stmt = db()->prepare('SELECT * FROM user WHERE EmailAddress = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch(); // returns one row as an array, or false if not found

// Check if the user exists AND the password matches
// password_verify() compares the plain-text password with the stored hash
if (!$user || !password_verify($password, $user['password'])) {
    header('Location: ../../login.php?error=Invalid+email+or+password');
    exit;
}

// Login successful — save user info in the session
$_SESSION['user_id']    = $user['UserID'];
$_SESSION['user_name']  = $user['Fname'];
$_SESSION['user_email'] = $user['EmailAddress'];

// If "Remember Me" was checked, set a cookie that lasts 30 days
// The cookie stores the user's ID so we can restore their session later
if (!empty($_POST['remember_me'])) {
    $cookieValue = base64_encode($user['UserID'] . ':' . $user['EmailAddress']);
    setcookie('mn_remember', $cookieValue, time() + (30 * 24 * 60 * 60), '/'); // 30 days
}

// Send the user to the home page
header('Location: ../../index.php');
exit;
