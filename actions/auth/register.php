<?php
/**
 * MarketNest — Register Action
 * This runs when the user submits the registration form.
 * It creates a new account in the database.
 */

require_once '../../config/db.php';
require_once '../../config/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../register.php');
    exit;
}

// Get all the form fields
$first    = trim($_POST['first_name'] ?? '');
$last     = trim($_POST['last_name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';

// Validate: make sure nothing is empty
if (empty($first) || empty($last) || empty($email) || empty($password)) {
    header('Location: ../../register.php?error=Please+fill+in+all+fields');
    exit;
}

// Make sure the two passwords match
if ($password !== $confirm) {
    header('Location: ../../register.php?error=Passwords+do+not+match');
    exit;
}

// Check if someone already has this email
$stmt = db()->prepare('SELECT UserID FROM user WHERE EmailAddress = ? LIMIT 1');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    header('Location: ../../register.php?error=An+account+with+that+email+already+exists');
    exit;
}

// Hash the password before saving — NEVER store plain-text passwords
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert the new user into the database
$stmt = db()->prepare(
    'INSERT INTO user (Fname, Lname, EmailAddress, password) VALUES (?, ?, ?, ?)'
);
$stmt->execute([$first, $last, $email, $hashedPassword]);

// Get the new user's ID (the auto-incremented value)
$newUserId = db()->lastInsertId();

// Automatically log the user in after they register
$_SESSION['user_id']    = $newUserId;
$_SESSION['user_name']  = $first;
$_SESSION['user_email'] = $email;

// Send them to the home page
header('Location: ../../index.php');
exit;
