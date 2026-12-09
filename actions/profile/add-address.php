<?php
/**
 * MarketNest — Profile Action: Add Address
 * Inserts a new shipping address for the logged-in user.
 */

require_once '../../config/auth.php';
require_once '../../config/db.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /marketnest/profile.php');
    exit;
}

$userId = $_SESSION['user_id'];
$street = trim($_POST['street'] ?? '');
$city   = trim($_POST['city']   ?? '');
$postal = trim($_POST['postal'] ?? '');

if ($street === '' || $city === '' || $postal === '') {
    header('Location: /marketnest/profile.php?error=Street,+city+and+postal+code+are+required');
    exit;
}

$pdo = db();
$stmt = $pdo->prepare(
    'INSERT INTO addresses (UserID, street, city, postal_code, CreatedBy)
     VALUES (?, ?, ?, ?, ?)'
);
$stmt->execute([$userId, $street, $city, $postal, $_SESSION['user_email'] ?? 'customer']);

header('Location: /marketnest/profile.php?success=Address+added');
exit;
