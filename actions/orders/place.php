<?php
/**
 * MarketNest — Place Order Action
 * This saves the order to the database when the customer submits checkout.
 */

require_once '../../config/db.php';
require_once '../../config/auth.php';

// Must be logged in and must be a POST request
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../checkout.php');
    exit;
}

// Get form fields
$firstName = trim($_POST['first_name'] ?? '');
$lastName  = trim($_POST['last_name']  ?? '');
$email     = trim($_POST['email']      ?? '');
$address   = trim($_POST['address']    ?? '') . ', ' .
             trim($_POST['city']       ?? '') . ', ' .
             trim($_POST['postal']     ?? '');

// Decode the cart from JSON (sent by JavaScript as a hidden field)
$cartJson = $_POST['cart_json'] ?? '[]';
$cartItems = json_decode($cartJson, true); // convert JSON string to PHP array

// Make sure the cart is not empty
if (empty($cartItems)) {
    header('Location: ../../checkout.php?error=Your+cart+is+empty');
    exit;
}

// Make sure all required fields are filled
if (empty($firstName) || empty($email)) {
    header('Location: ../../checkout.php?error=Please+fill+in+all+fields');
    exit;
}

// Generate a unique order number like "MN-82741"
$orderNumber = 'MN-' . rand(10000, 99999);

// Calculate the total from the cart items
$total = 0;
foreach ($cartItems as $item) {
    $total += (float)$item['price'] * (int)$item['qty'];
}

$pdo = db();

// Insert the order into the orders table
$stmt = $pdo->prepare(
    'INSERT INTO orders (order_number, UserID, customer_name, email, address, order_date, total, status)
     VALUES (?, ?, ?, ?, ?, CURDATE(), ?, "Pending")'
);
$stmt->execute([
    $orderNumber,
    $_SESSION['user_id'],
    $firstName . ' ' . $lastName,
    $email,
    $address,
    $total
]);

// Insert each cart item into order_items
// Each item becomes one row linked to this order
$itemStmt = $pdo->prepare(
    'INSERT INTO order_items (order_number, product_id, quantity, price) VALUES (?, ?, ?, ?)'
);
foreach ($cartItems as $item) {
    $itemStmt->execute([
        $orderNumber,
        (int)$item['id'],
        (int)$item['qty'],
        (float)$item['price']
    ]);
}

// Save the order number in the session so the confirmation page can show it
$_SESSION['last_order'] = $orderNumber;

// Send them to the confirmation page
header('Location: ../../order-confirmation.php');
exit;
