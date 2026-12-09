<?php
/**
 * MarketNest — Place Order Action
 * Saves the order to the database when the customer submits checkout.
 * Prices are always read from the products table, never trusted from the browser,
 * and stock is checked and reduced in the same transaction.
 */

require_once '../../config/db.php';
require_once '../../config/auth.php';
require_once '../../config/inventory.php';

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

if (empty($firstName) || empty($email)) {
    header('Location: ../../checkout.php?error=Please+fill+in+all+fields');
    exit;
}

// Decode the cart from JSON (sent by JavaScript as a hidden field)
$cartItems = json_decode($_POST['cart_json'] ?? '[]', true);
if (!is_array($cartItems) || empty($cartItems)) {
    header('Location: ../../checkout.php?error=Your+cart+is+empty');
    exit;
}

// Combine quantities per product ID
$quantities = [];
foreach ($cartItems as $item) {
    $pid = (int)($item['id']  ?? 0);
    $qty = (int)($item['qty'] ?? 0);
    if ($pid > 0 && $qty > 0) {
        $quantities[$pid] = ($quantities[$pid] ?? 0) + $qty;
    }
}

$pdo = db();

// Generate a unique order number like "MN-82741"
$check = $pdo->prepare('SELECT COUNT(*) FROM orders WHERE order_number = ?');
do {
    $orderNumber = 'MN-' . random_int(10000, 99999);
    $check->execute([$orderNumber]);
} while ($check->fetchColumn() > 0);

$createdBy = $_SESSION['user_email'] ?? 'customer';

$pdo->beginTransaction();
try {
    // Look up the real price and stock of each product from the database.
    // FOR UPDATE locks the rows so two customers can't buy the last item at once.
    $lines = [];
    $total = 0;
    $productStmt = $pdo->prepare(
        'SELECT product_id, product_name, price, stock FROM products WHERE product_id = ? FOR UPDATE'
    );
    foreach ($quantities as $pid => $qty) {
        $productStmt->execute([$pid]);
        $product = $productStmt->fetch();
        if (!$product) {
            continue; // product no longer exists — skip it
        }
        if ((int)$product['stock'] < $qty) {
            $pdo->rollBack();
            $msg = (int)$product['stock'] > 0
                ? 'Only ' . (int)$product['stock'] . ' of "' . $product['product_name'] . '" left in stock. Please lower the quantity in your cart.'
                : '"' . $product['product_name'] . '" is out of stock. Please remove it from your cart.';
            header('Location: ../../checkout.php?error=' . urlencode($msg));
            exit;
        }
        $price   = (float)$product['price'];
        $lines[] = ['id' => $pid, 'qty' => $qty, 'price' => $price, 'stock' => (int)$product['stock']];
        $total  += $price * $qty;
    }

    if (empty($lines)) {
        $pdo->rollBack();
        header('Location: ../../checkout.php?error=None+of+the+items+in+your+cart+are+available');
        exit;
    }

    // Insert the order into the orders table
    $stmt = $pdo->prepare(
        'INSERT INTO orders (order_number, UserID, customer_name, email, address, order_date, total, status, CreatedBy)
         VALUES (?, ?, ?, ?, ?, CURDATE(), ?, "Pending", ?)'
    );
    $stmt->execute([
        $orderNumber,
        $_SESSION['user_id'],
        trim($firstName . ' ' . $lastName),
        $email,
        $address,
        $total,
        $createdBy,
    ]);

    // Each cart item becomes one order_items row, and its stock goes down
    $itemStmt = $pdo->prepare(
        'INSERT INTO order_items (order_number, product_id, quantity, price, CreatedBy) VALUES (?, ?, ?, ?, ?)'
    );
    foreach ($lines as $line) {
        $itemStmt->execute([$orderNumber, $line['id'], $line['qty'], $line['price'], $createdBy]);
        setProductStock($pdo, $line['id'], $line['stock'] - $line['qty'], $createdBy);
    }

    // The order is placed, so empty this customer's saved cart
    $pdo->prepare('DELETE FROM cart WHERE UserID = ?')->execute([$_SESSION['user_id']]);

    $pdo->commit();
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    header('Location: ../../checkout.php?error=Could+not+place+your+order.+Please+try+again.');
    exit;
}

// Save the order number in the session so the confirmation page can show it
$_SESSION['last_order'] = $orderNumber;

header('Location: ../../order-confirmation.php');
exit;
