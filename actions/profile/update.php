<?php
/**
 * MarketNest — Profile Action: Update Personal Info
 * Updates the user's first name, last name, and phone number.
 */

require_once '../../config/auth.php';
require_once '../../config/db.php';
requireLogin(); // must be logged in

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /marketnest/profile.php');
    exit;
}

$userId    = $_SESSION['user_id'];
$firstName = trim($_POST['first_name'] ?? '');
$lastName  = trim($_POST['last_name']  ?? '');
$phone     = trim($_POST['phone']      ?? '');

if ($firstName === '' || $lastName === '') {
    header('Location: /marketnest/profile.php?error=Name+fields+are+required');
    exit;
}

$pdo = db();
// user table uses Fname / Lname (the original column names from the SQL)
$stmt = $pdo->prepare(
    'UPDATE user SET Fname = ?, Lname = ?, PhoneNumber = ? WHERE UserID = ?'
);
$stmt->execute([$firstName, $lastName, $phone, $userId]);

// Update the name shown in the navbar session variable
$_SESSION['user_name'] = $firstName . ' ' . $lastName;

header('Location: /marketnest/profile.php?success=Profile+updated');
exit;
