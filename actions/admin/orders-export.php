<?php
/**
 * MarketNest — Admin Action: Export Orders as CSV
 * Sends a downloadable CSV of all orders.
 */

require_once '../../config/auth.php';
require_once '../../config/db.php';
requireAdmin();

$pdo = db();

$orders = $pdo->query(
    'SELECT order_number, customer_name, customer_email,
            order_date, total, status
     FROM orders
     ORDER BY CreatedAt DESC'
)->fetchAll();

// Tell the browser to download this as a file
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="orders_' . date('Y-m-d') . '.csv"');

$out = fopen('php://output', 'w');

// CSV column headers
fputcsv($out, ['Order #', 'Customer', 'Email', 'Date', 'Total', 'Status']);

foreach ($orders as $o) {
    fputcsv($out, [
        $o['order_number'],
        $o['customer_name'],
        $o['customer_email'],
        $o['order_date'],
        $o['total'],
        $o['status'],
    ]);
}

fclose($out);
exit;
