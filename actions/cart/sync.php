<?php
/**
 * MarketNest — Cart Sync Action (called by JavaScript with fetch)
 * Saves a logged-in customer's cart into the cart table.
 * The browser sends the whole cart as JSON; this replaces the user's cart rows.
 */

require_once '../../config/auth.php';
require_once '../../config/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'POST required']);
    exit;
}

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Not logged in']);
    exit;
}

$items = json_decode(file_get_contents('php://input'), true);
if (!is_array($items)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid cart data']);
    exit;
}

$userId = (int)$_SESSION['user_id'];
$pdo    = db();

// Combine duplicate product IDs and drop anything invalid
$clean = [];
foreach ($items as $item) {
    $pid = (int)($item['id'] ?? 0);
    $qty = (int)($item['qty'] ?? 0);
    if ($pid > 0 && $qty > 0) {
        $clean[$pid] = ($clean[$pid] ?? 0) + min($qty, 999);
    }
}

$pdo->beginTransaction();
try {
    $pdo->prepare('DELETE FROM cart WHERE UserID = ?')->execute([$userId]);

    // Only insert products that actually exist
    $insert = $pdo->prepare(
        'INSERT INTO cart (UserID, product_id, quantity, CreatedBy)
         SELECT ?, product_id, ?, ? FROM products WHERE product_id = ?'
    );
    $createdBy = $_SESSION['user_email'] ?? 'customer';
    foreach ($clean as $pid => $qty) {
        $insert->execute([$userId, $qty, $createdBy, $pid]);
    }
    $pdo->commit();
} catch (PDOException $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not save cart']);
    exit;
}

echo json_encode(['ok' => true]);
