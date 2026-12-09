<?php
/**
 * MarketNest — Admin Action: Export Inventory as CSV
 * Sends a downloadable CSV file straight from the database.
 * No HTML output — just headers + CSV text.
 */

require_once '../../config/auth.php';
require_once '../../config/db.php';
requireAdmin();

$pdo = db();

$rows = $pdo->query(
    'SELECT p.product_id, p.product_name, p.category,
            i.stock
     FROM inventory i
     JOIN products p ON i.product_id = p.product_id
     ORDER BY p.product_name ASC'
)->fetchAll();

// Tell the browser this is a file download, not a web page
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="inventory_' . date('Y-m-d') . '.csv"');

// Open PHP's output stream so we can write directly to the browser
$out = fopen('php://output', 'w');

// Write the header row
fputcsv($out, ['Product ID', 'Product Name', 'Category', 'Stock']);

// Write one CSV row per product
foreach ($rows as $row) {
    fputcsv($out, [
        $row['product_id'],
        $row['product_name'],
        $row['category'] ?? '',
        $row['stock'],
    ]);
}

fclose($out);
exit;
